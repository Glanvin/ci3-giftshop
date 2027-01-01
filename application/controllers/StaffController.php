<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class StaffController extends CI_Controller {

	private $sku_exclude_id = NULL;

	// Loads the models, upload library and rule set every staff action needs.
	// Acts as the access control: non-staff roles are bounced to login.
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');$this->load->model('Product_model');
		$this->load->model('Category_model');$this->load->model('Reservation_model');
		$this->load->model('Tag_model');
		$this->load->library('upload');$this->config->load('form_rules');
		$this->load->model('Announcement_model');

		if ( ! $this->User_model->is_staff($this->session->userdata('role'))) {
			redirect('auth/login');
		}
	}

	// Landing page for staff: total, pending and completed counts plus recent rows.
	// Everything is precomputed in the model so the view only loops and formats.
	public function dashboard()
	{
		$data = array(
			'title' => 'Dashboard - Staff',
			'active' => 'dashboard',
			'total' => $this->Product_model->get_counts(),
			'pending' => $this->Reservation_model->count_pending(),
			'completed' => $this->Reservation_model->count_completed(),
			'recent' => $this->Reservation_model->get_recent(5),
			'announcements' => $this->Announcement_model->get_all()
		);

		$this->load->view('templates/staff_header',$data);
		$this->load->view('staff/dashboard',$data);
		$this->load->view('templates/footer',$data);
	}

	// Product table for staff, filtered by the `filter` query string.
	// The filter is whitelisted to active/low/out here, defaulting to all.
	public function inventory()
	{
		$this->_render_inventory();
	}

	/** Return product matches for the inventory stock-in search field. */
	public function search_stock_products()
	{
		if ($this->input->method(TRUE) !== 'GET') {
			show_error('Method not allowed.', 405);
		}

		$query = substr(trim((string) $this->input->get('q', TRUE)), 0, 100);
		$products = $query === '' ? array() : $this->Product_model->search_for_stock_in($query);
		$results = array();
		foreach ($products as $product) {
			$results[] = array(
				'id' => (int) $product['id'],
				'name' => $product['name'],
				'sku' => (string) $product['sku'],
				'stock_quantity' => (int) $product['stock_quantity']
			);
		}

		$this->output
			->set_content_type('application/json')
			->set_output(json_encode(array('results' => $results)));
	}

	/**
	 * Creates a product from the inventory form.
	 *
	 * Runs the shared `giftshop_product` rule set, rejects a duplicate SKU
	 * (via `sku_exists`), and saves the uploaded image before inserting.
	 * Every failure path flashes a reason and redirects back to the
	 * inventory list, so the view is never reached on a bad POST.
	 *
	 * @return void
	 */
	public function add_category()
	{
	    $this->load->library('form_validation');
	    $this->load->model('Category_model');

	    // Only validate that it is required and under max length
	    $this->form_validation->set_rules('name', 'Category Name', 'trim|required|max_length[100]');

	    if ($this->form_validation->run() === FALSE) {
	        // Validation failed (e.g. empty input)
	        $this->session->set_flashdata('error', validation_errors());
	        redirect('staff/inventory');
	        return;
	    }

	    $category_name = trim($this->input->post('name', TRUE));

	    $query = $this->db->get_where('categories', array('name' => $category_name));

	    if ($query->num_rows() > 0) {
	        $this->session->set_flashdata('message', 'This category already exists.');
	    } else {
	        // Insert new category
	        $this->Category_model->add(array('name' => $category_name));
	        $this->Tag_model->ensure_for_category_name($category_name);
	        $this->session->set_flashdata('message', 'Category added successfully!');
	    }

	    redirect('staff/inventory');
	}

	public function add_product()
	{
		$this->load->helper('pricing');
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('staff/inventory');
		}

		$this->form_validation->set_error_delimiters('', '');
		$rules = $this->config->item('giftshop_product');
		foreach ($rules as &$rule) {
			if ($rule['field'] === 'price') {
				$rule['label'] = 'Base Price';
				$rule['rules'] = 'required|trim|regex_match[/^[0-9]{1,8}(?:[.][0-9]{1,2})?$/D]|greater_than[0]';
				$rule['errors'] = array('regex_match' => 'Base Price must have up to two decimal places and be at most ₱99,999,999.99.', 'greater_than' => 'Base Price must be greater than zero.');
			}
		}
		unset($rule);
		$rules[] = array(
			'field' => 'markup_percent',
			'label' => 'Markup',
			'rules' => 'trim|regex_match[/^[0-9]{1,8}(?:[.][0-9]{1,2})?$/D]',
			'errors' => array('regex_match' => 'Markup must be a nonnegative percentage with up to two decimal places.')
		);
		$this->form_validation->set_rules($rules);

		$posted_price = $this->input->post('price');
		$posted_markup = $this->input->post('markup_percent');
		if (($posted_price !== NULL && ! is_string($posted_price)) || ($posted_markup !== NULL && ! is_string($posted_markup))) {
			$this->form_validation->set_error('price', 'Base Price and Markup must each be a single numeric value.');
			$this->_render_inventory('addProductModal');
			return;
		}
		if ($this->form_validation->run() === FALSE) {
			$this->_render_inventory('addProductModal');
			return;
		}

		$markup = $this->form_validation->set_value('markup_percent');
		$total_price = giftshop_price_with_markup($this->form_validation->set_value('price'), $markup === '' ? '0' : $markup);
		if ($total_price === NULL) {
			$this->form_validation->set_error('markup_percent', 'The selling price after markup cannot exceed ₱99,999,999.99.');
			$this->_render_inventory('addProductModal');
			return;
		}

		$upload = $this->_upload_product_image('product_' . time() . '_');
		if ($upload['error'] !== NULL) {
			$this->_render_inventory('addProductModal', $upload['error']);
			return;
		}

		$tag_id = (int) $this->input->post('tag_id', TRUE);
		if ($tag_id <= 0 || ! $this->Tag_model->get_by_id($tag_id)) {
			$category = $this->db->select('name')->get_where('categories', array('id' => (int) $this->input->post('category_id')))->row_array();
			$tag_id = $category ? $this->Tag_model->ensure_for_category_name($category['name']) : $this->Tag_model->ensure_others();
		}

		$product = array(
			'name' => $this->input->post('name', TRUE),
			'category_id' => (int) $this->input->post('category_id'),
			'tag_id' => $tag_id,
			'description' => $this->input->post('description', TRUE),
			'price' => $total_price,
			'stock_quantity' => (int) $this->input->post('stock_quantity'),
			'sku' => $this->input->post('sku', TRUE),
			'size' => $this->input->post('size', TRUE),
			'color' => $this->input->post('color', TRUE),
			'status' => $this->input->post('status', TRUE),
			'low_stock_threshold' => $this->input->post('low_stock_threshold', TRUE) !== '' ? (int) $this->input->post('low_stock_threshold', TRUE) : 10,
			'image_url' => $upload['image_url']
		);

		if ($this->Product_model->add($product)) {
			set_notification('success', 'Product added successfully.');
		} else {
			set_notification('danger', 'Could not save the product. Please try again.');
		}
		redirect('staff/inventory');
	}

	/**
	 * Processes a Stock In request submitted from the inventory stock modal.
	 * Validates product selection and quantity before adding stock.
	 *
	 * @return void
	 */
	public function process_stock_in()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('staff/inventory');
		}

		$this->form_validation->set_error_delimiters('', '');
		$this->form_validation->set_rules($this->config->item('giftshop_stock_in'));
		if ($this->form_validation->run() === FALSE) {
			$selected_product = $this->Product_model->get_by_id((int) $this->input->post('product_id', TRUE), FALSE);
			$this->_render_inventory('stockInModal', NULL, $selected_product);
			return;
		}

		$product_id = (int) $this->input->post('product_id', TRUE);
		$quantity = (int) $this->input->post('quantity', TRUE);
		$product = $this->Product_model->get_by_id($product_id, FALSE);
		$success = $this->Product_model->process_stock_in(
			$product_id,
			$quantity,
			$this->input->post('reference_no', TRUE),
			$this->input->post('supplier', TRUE),
			$this->input->post('notes', TRUE),
			$this->session->userdata('user_id')
		);
		if ($success) {
			set_notification('success', "Added {$quantity} unit(s) to {$product['name']}.");
		} else {
			set_notification('danger', 'Failed to update stock quantity. Please try again.');
		}
		redirect('staff/inventory');
	}

	/**
	 * Renders the edit form for a product and applies the update POST.
	 *
	 * A missing id is a hard 404 via `show_error`. On submit the same
	 * rule set runs, the SKU check excludes this product's own id, and a
	 * new image is optional: `image_url` is only overwritten when an
	 * upload actually succeeded, otherwise the existing path is kept.
	 *
	 * @param  int    $id Product id from the URL.
	 * @return void
	 */
	/**
     * Deletes a category by ID.
     */
    public function delete_category($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            redirect('staff/inventory');
        }

        if ($this->Category_model->delete((int) $id)) {
            set_notification('success', 'Category deleted successfully.');
        } else {
            set_notification('danger', 'Could not delete the category. Remove its products first.');
        }
        redirect('staff/inventory');
    }
	public function edit_product($id)
	{
		$this->load->helper('pricing');
		$this->sku_exclude_id = (int) $id;
		$product = $this->Product_model->get_by_id((int) $id, FALSE);

		if ( ! $product) {
			show_error('Product not found.');
		}

		$error = NULL;
		$manual_field_errors = array();
		if ($this->input->post('update')) {
			$this->form_validation->set_error_delimiters('', '');
			$rules = $this->config->item('giftshop_product');
			foreach ($rules as &$rule) {
				if ($rule['field'] === 'price') {
					$rule['label'] = 'Base Price';
					$rule['rules'] = 'required|trim|regex_match[/^[0-9]{1,8}(?:[.][0-9]{1,2})?$/D]|greater_than[0]';
					$rule['errors'] = array('regex_match' => 'Base Price must have up to two decimal places and be at most ₱99,999,999.99.', 'greater_than' => 'Base Price must be greater than zero.');
				}
			}
			unset($rule);
			$rules[] = array(
				'field' => 'markup_percent',
				'label' => 'Markup',
				'rules' => 'trim|regex_match[/^[0-9]{1,8}(?:[.][0-9]{1,2})?$/D]',
				'errors' => array('regex_match' => 'Markup must be a nonnegative percentage with up to two decimal places.')
			);
			$this->form_validation->set_rules($rules);

			$posted_price = $this->input->post('price');
			$posted_markup = $this->input->post('markup_percent');
			if (($posted_price !== NULL && ! is_string($posted_price)) || ($posted_markup !== NULL && ! is_string($posted_markup))) {
				$error = 'Base Price and Markup must each be a single numeric value.';
				$manual_field_errors['price'] = $error;
			} elseif ($this->form_validation->run() === FALSE) {
				$error = implode(' ', $this->form_validation->error_array());
			} else {
				$markup = $this->form_validation->set_value('markup_percent');
				$total_price = giftshop_price_with_markup($this->form_validation->set_value('price'), $markup === '' ? '0' : $markup);
				$sku = $this->input->post('sku', TRUE);

				if ($total_price === NULL) {
					$error = 'The selling price after markup cannot exceed ₱99,999,999.99.';
					$manual_field_errors['markup_percent'] = $error;
				} elseif ($sku && $this->Product_model->sku_exists($sku, (int) $id)) {
					$error = "Error: SKU '$sku' already exists!";
					$manual_field_errors['sku'] = $error;
				} else {
					$upload = $this->_upload_product_image('product_' . time() . '_');
					if ($upload['error'] !== NULL) {
						$error = $upload['error'];
						$manual_field_errors['product_image'] = $error;
					} else {
						$tag_id = (int) $this->input->post('tag_id', TRUE);
						if ($tag_id <= 0 || ! $this->Tag_model->get_by_id($tag_id)) {
							$category = $this->db->select('name')->get_where('categories', array('id' => (int) $this->input->post('category_id')))->row_array();
							$tag_id = $category ? $this->Tag_model->ensure_for_category_name($category['name']) : $this->Tag_model->ensure_others();
						}

						$fields = array(
							'name' => $this->input->post('name', TRUE),
							'category_id' => (int) $this->input->post('category_id'),
							'tag_id' => $tag_id,
							'description' => $this->input->post('description', TRUE),
							'price' => $total_price,
							'stock_quantity' => (int) $this->input->post('stock_quantity'),
							'sku' => $sku,
							'size' => $this->input->post('size', TRUE),
							'color' => $this->input->post('color', TRUE),
							'status' => $this->input->post('status', TRUE),
							'low_stock_threshold' => $this->input->post('low_stock_threshold', TRUE) !== '' ? (int) $this->input->post('low_stock_threshold', TRUE) : 10
						);
						if ($upload['image_url'] !== '') {
							$fields['image_url'] = $upload['image_url'];
						}

						$this->Product_model->update((int) $id, $fields);
						$this->session->set_flashdata('message', 'Product Updated Successfully');
						redirect('staff/inventory');
					}
				}
			}
		}

		$this->Tag_model->sync_from_categories();

		$data = array(
			'title' => 'Edit Product',
			'active' => 'inventory',
			'error' => $error,
			'field_errors' => $manual_field_errors + $this->form_validation->error_array(),
			'product' => $product,
			'categories' => $this->Category_model->get_all(),
			'tags' => $this->Tag_model->get_all()
		);

		$this->load->view('templates/staff_header', $data);
		$this->load->view('staff/edit_product', $data);
		$this->load->view('templates/footer', $data);
	}

	// Deletes a product by id and flashes a confirmation for the inventory list.
	// Unguarded beyond the constructor's staff check; no confirmation step.
	public function delete_product($id)
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('staff/inventory');
		}

		if ($this->Product_model->delete((int) $id)) {
			set_notification('success', 'Product deleted.');
		} else {
			set_notification('danger', 'Could not delete the product. It may have reservations or inventory logs.');
		}
		redirect('staff/inventory');
	}

	// Reservation queue for staff, filtered by status via the URL segment.
	// Also returns per-status counts so the view can render the filter tabs.
	public function reservations($filter = 'all')
	{
		if ( ! in_array($filter, array_merge(array('all'), Reservation_model::STATUSES), TRUE)) {$filter = 'all';
		}

		$data = array(
			'title' => 'Reservations - Staff',
			'active' => 'reservations',
			'filter' => $filter,
			'counts' => $this->Reservation_model->get_status_counts(),
			'reservations' => $this->Reservation_model->get_all($filter),
			'res_message' => $this->session->flashdata('res_message')
		);

		$this->load->view('templates/staff_header',$data);
		$this->load->view('staff/reservations',$data);
		$this->load->view('templates/footer',$data);
	}

	// Read-only detail view of one reservation with its items and customer.
	// Items are fetched separately so the header row is not repeated per line.
	public function view_reservation($id)
	{
		$res = $this->Reservation_model->get_with_user((int)$id);

		if ( ! $res) {
			show_error('Reservation not found.');
		}

		$data = array(
			'title' => 'View Reservation',
			'active' => 'reservations',
			'res' => $res,
			'id' => (int) $id,
			'items' => $this->Reservation_model->get_items((int)$id)
		);

		$this->load->view('templates/staff_header',$data);
		$this->load->view('staff/view_reservation',$data);
		$this->load->view('templates/footer',$data);
	}

	/**
	 * Applies a status change posted from the reservation edit screen.
	 *
	 * The new status is checked against `Reservation_model::STATUSES`
	 * before it is written, and the resulting message is HTML so the view
	 * can bold the new status. Runs before the record is loaded, since a
	 * redirect always follows a valid transition.
	 *
	 * @param  int $id Reservation id from the URL.
	 * @return void
	 */
	public function edit_reservation($id)
	{
		if ($this->input->post('update_status')) {
			$rules = $this->config->item('giftshop_reservation_status');
			$rules[] = array('field' => 'or_number', 'label' => 'OR Number', 'rules' => 'trim|max_length[50]');
			$this->form_validation->set_rules($rules);
			$posted_status = $this->input->post('new_status');
			$posted_or_number = $this->input->post('or_number');
			if (($posted_status !== NULL && ! is_string($posted_status)) || ($posted_or_number !== NULL && ! is_string($posted_or_number))) {
				set_notification('danger', 'Enter a valid status and OR number.');
				redirect('staff/reservation/edit/' . (int) $id);
				return;
			}
			$is_valid = $this->form_validation->run();
			if ($is_valid && $posted_status === 'completed' && trim((string) $posted_or_number) === '') {
				set_notification('danger', 'Enter an OR number before completing the reservation.');
				redirect('staff/reservation/edit/' . (int) $id);
				return;
			}
			if ($is_valid) {
				$new_status = $this->input->post('new_status', TRUE);
				$or_number = trim((string) $this->input->post('or_number', TRUE));
				$this->Reservation_model->update_status((int) $id, $new_status, $or_number);
				set_notification('success', 'Reservation status updated to ' . ucfirst($new_status) . '.');
			} else {
				set_notification('danger', 'Choose a valid reservation status and enter an OR number of 50 characters or fewer.');
			}
			redirect('staff/reservations');
		}

		$res = $this->Reservation_model->get_with_user((int)$id);

		if ( ! $res) {
			show_error('Reservation not found.');
		}

		$data = array(
			'title' => 'Edit Reservation',
			'active' => 'reservations',
			'res' => $res
		);

		$this->load->view('templates/staff_header',$data);
		$this->load->view('staff/edit_reservation',$data);
		$this->load->view('templates/footer',$data);
	}

	/**
	 * Renders the staff reports page: revenue, trends and stock levels.
	 *
	 * Pulls six months of reservation history and a stock summary, then
	 * splits the monthly rows into separate month/count/revenue series so
	 * the chart view does not have to reshape them.
	 *
	 * @return void
	 */
	public function reports()
	{
		$monthly =$this->Reservation_model->monthly(6);
		$stock =$this->Reservation_model->stock_summary();

		$data = array(
			'title' => 'Reports - Staff',
			'active' => 'reports',
			'total_revenue' => $this->Reservation_model->total_revenue('completed'),
			'pending_revenue' => $this->Reservation_model->total_revenue('pending'),
			'total_res' => $this->Reservation_model->total_count(),
			'top_products' => $this->Reservation_model->top_products(5), 			'months' =>$monthly['months'],
			'monthly_counts' => $monthly['counts'],
			'monthly_revenue' => $monthly['revenue'],
			'stock_ok' => $stock['ok'],
			'stock_low' => $stock['low'],
			'stock_out' => $stock['out']
		);

		$this->load->view('templates/staff_header',$data);
		$this->load->view('staff/reports',$data);
		$this->load->view('templates/footer',$data);
	}

	/* ------------------------------------------------------------------ */
	/*  Helpers                                                            */
	/* ------------------------------------------------------------------ */

	public function category_exists($category_id)
	{
		if ($this->Category_model->exists($category_id)) {
			return TRUE;
		}
		$this->form_validation->set_message('category_exists', 'Choose an available category.');
		return FALSE;
	}

	public function category_name_available($name)
	{
		if ( ! $this->Category_model->name_exists($name)) {
			return TRUE;
		}
		$this->form_validation->set_message('category_name_available', 'This category already exists.');
		return FALSE;
	}

	public function sku_available($sku)
	{
		if (trim((string) $sku) === '' || ! $this->Product_model->sku_exists($sku, $this->sku_exclude_id)) {
			return TRUE;
		}
		$this->form_validation->set_message('sku_available', 'This SKU is already in use.');
		return FALSE;
	}

	public function stock_product_exists($product_id)
	{
		if ($this->Product_model->get_by_id((int) $product_id, FALSE)) {
			return TRUE;
		}
		$this->form_validation->set_message('stock_product_exists', 'Choose an available product.');
		return FALSE;
	}

	private function _render_inventory($open_modal = '', $upload_error = NULL, $selected_stock_product = NULL)
	{
		$this->load->helper('pricing');
		$this->Tag_model->sync_from_categories();
		$filter = $this->input->get('filter', TRUE);
		if ( ! in_array($filter, array('active', 'low', 'out'), TRUE)) {
			$filter = 'all';
		}

		$data = array(
			'title' => 'Inventory - Staff',
			'active' => 'inventory',
			'filter' => $filter,
			'products' => $this->Product_model->get_by_filter($filter),
			'counts' => $this->Product_model->get_counts(),
			'categories' => $this->Category_model->get_all(),
			'tags' => $this->Tag_model->get_all(),
			'inventory_logs' => $this->Product_model->get_inventory_logs(100),
			'message' => $this->session->flashdata('message'),
			'open_modal' => $open_modal,
			'upload_error' => $upload_error,
			'selected_stock_product' => $selected_stock_product
		);

		$this->load->view('templates/staff_header', $data);
		$this->load->view('staff/inventory', $data);
		$this->load->view('templates/footer', $data);
	}

	/**
	 * Saves `product_image` into `uploads/products/` and returns its path.
	 *
	 * Never fails hard: a missing upload returns an empty path with a NULL
	 * error so callers can treat the image as optional. The directory is
	 * created on demand, the original name is sanitised to
	 * `[a-zA-Z0-9._-]` and prefixed to avoid collisions, and anything the
	 * Upload library rejects comes back as a stripped error string.
	 *
	 * @param  string $prefix Filename prefix, normally `product_<time>_`.
	 * @return array  ['image_url' => string, 'error' => string|NULL]
	 */
	private function _upload_product_image($prefix)
	{
		if (empty($_FILES['product_image']['name'])) {
			return array('image_url' => '', 'error' => NULL);
		}

		$upload_directory = FCPATH . 'uploads/products';
		if ( ! is_dir($upload_directory)) {
			if ( ! mkdir($upload_directory, 0775, TRUE) && ! is_dir($upload_directory)) {
				return array('image_url' => '', 'error' => 'The product upload folder could not be created.');
			}
		}
		$dir = realpath($upload_directory);
		if ($dir === FALSE) {
			return array('image_url' => '', 'error' => 'The product upload folder could not be found.');
		}
		$dir = rtrim($dir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
		if ( ! is_really_writable($dir)) {
			@chmod($dir, 0775);
		}
		if ( ! is_really_writable($dir)) {
			return array('image_url' => '', 'error' => 'The web server cannot write to uploads/products/. Make that folder writable by the PHP server.');
		}

		$original = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['product_image']['name']));

		$this->upload->initialize(array(
			'upload_path' => $dir,
			'allowed_types' => 'gif|jpg|jpeg|png|webp',
			'max_size' => 5120,
			'file_name' => $prefix .$original,
			'overwrite' => FALSE
		));

		if ($this->upload->do_upload('product_image')) {
			$fdata =$this->upload->data();
			return array('image_url' => 'uploads/products/' . $fdata['file_name'], 'error' => NULL);
		}

		return array('image_url' => '', 'error' => 'Error: ' . strip_tags($this->upload->display_errors()));
	}


public function add_announcement()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('StaffController/dashboard');
		}

		$type = $this->input->post('type', TRUE) === 'featured' ? 'featured' : 'update';
		$badge_color = $this->input->post('badge_color', TRUE) === 'maroon' ? 'maroon' : 'gold';
		$event_date = $this->input->post('event_date', TRUE);
		$description = trim((string) $this->input->post('description', TRUE));

		if ($description === '' || $event_date === '') {
			set_notification('danger', 'Please fill in the date and description.');
			redirect('StaffController/dashboard');
			return;
		}

		$upload = $this->_upload_product_image('announce_' . time() . '_');
		if ($upload['error'] !== NULL) {
			set_notification('danger', $upload['error']);
			redirect('StaffController/dashboard');
			return;
		}

		$data = array(
			'type' => $type,
			'badge_text' => trim((string) $this->input->post('badge_text', TRUE)) ?: ($type === 'featured' ? 'NEW' : 'Restock'),
			'badge_color' => $badge_color,
			'title' => $type === 'featured' ? trim((string) $this->input->post('title', TRUE)) : NULL,
			'description' => $description,
			'image_url' => $upload['image_url'] !== '' ? $upload['image_url'] : NULL,
			'event_date' => $event_date
		);

		$this->Announcement_model->add($data);
		set_notification('success', 'Announcement added successfully.');
		redirect('StaffController/dashboard');
	}

	public function update_announcement($id)
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('StaffController/dashboard');
		}

		$type = $this->input->post('type', TRUE) === 'featured' ? 'featured' : 'update';
		$badge_color = $this->input->post('badge_color', TRUE) === 'maroon' ? 'maroon' : 'gold';

		$upload = $this->_upload_product_image('announce_' . time() . '_');
		if ($upload['error'] !== NULL) {
			set_notification('danger', $upload['error']);
			redirect('StaffController/dashboard');
			return;
		}

		$fields = array(
			'type' => $type,
			'badge_text' => trim((string) $this->input->post('badge_text', TRUE)) ?: ($type === 'featured' ? 'NEW' : 'Restock'),
			'badge_color' => $badge_color,
			'title' => $type === 'featured' ? trim((string) $this->input->post('title', TRUE)) : NULL,
			'description' => trim((string) $this->input->post('description', TRUE)),
			'event_date' => $this->input->post('event_date', TRUE)
		);

		if ($upload['image_url'] !== '') {
			$fields['image_url'] = $upload['image_url'];
		}

		$this->Announcement_model->update((int) $id, $fields);
		set_notification('success', 'Announcement updated.');
		redirect('StaffController/dashboard');
}

	public function delete_announcement($id)
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('StaffController/dashboard');
		}

		$this->Announcement_model->delete((int) $id);
		set_notification('success', 'Announcement deleted.');
		redirect('StaffController/dashboard');	
	}

}