<?php  

public function test() {
    // Load model
    $this->load->model('Generalmodel');

    // 1. Fetch all
    $data['all'] = $this->Generalmodel->get_all('settings');

    // 2. Fetch by ID
    $data['one'] = $this->Generalmodel->show_data_id('settings', 1, 'id');

    // 3. Multiple conditions
    $data['multi'] = $this->Generalmodel->get_where('users', ['status' => 1, 'role' => 'admin']);

    // 4. Limit
    $data['limited'] = $this->Generalmodel->get_limit('users', 5);

    // 5. Ascending order
    $data['asc'] = $this->Generalmodel->get_order_asc('users', 'username');

    // 6. Descending order
    $data['desc'] = $this->Generalmodel->get_order_desc('users', 'created_at');

    // 7. Limit + Order
    $data['limited_order'] = $this->Generalmodel->get_limit_order('users', 3, 'id', 'DESC');

    // 8. Three conditions
    $data['three'] = $this->Generalmodel->get_three_conditions(
        'orders',
        ['status' => 'pending'],
        ['payment_status' => 'paid'],
        ['customer_id' => 10]
    );

    // 9. Single row
    $data['row'] = $this->Generalmodel->get_row('settings', ['id' => 1]);

    print_r($data['row']); // Example
}


?>
