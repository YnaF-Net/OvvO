<?php
$migrations = glob(__DIR__ . '/database/migrations/*.php');
$schemas = [
    'create_room_types_table' => "\$table->string('name');\n            \$table->text('description')->nullable();\n            \$table->integer('capacity');\n            \$table->boolean('breakfast_included')->default(false);\n            \$table->decimal('base_price', 15, 2);",
    'create_rooms_table' => "\$table->string('room_number')->unique();\n            \$table->foreignId('room_type_id')->constrained('room_types')->cascadeOnDelete();\n            \$table->string('floor');\n            \$table->string('status')->default('Available');",
    'create_guests_table' => "\$table->string('identity_number')->unique();\n            \$table->string('full_name');\n            \$table->enum('gender', ['L', 'P']);\n            \$table->string('phone');\n            \$table->string('email')->nullable();\n            \$table->text('address')->nullable();",
    'create_reservations_table' => "\$table->string('booking_number')->unique();\n            \$table->foreignId('guest_id')->constrained('guests')->cascadeOnDelete();\n            \$table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();\n            \$table->date('checkin_date');\n            \$table->date('checkout_date');\n            \$table->integer('total_night');\n            \$table->string('status')->default('Reserved');",
    'create_checkins_table' => "\$table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();\n            \$table->dateTime('checkin_datetime');\n            \$table->foreignId('checked_by')->constrained('users')->cascadeOnDelete();",
    'create_checkouts_table' => "\$table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();\n            \$table->dateTime('checkout_datetime');\n            \$table->foreignId('checked_by')->constrained('users')->cascadeOnDelete();",
    'create_room_inspections_table' => "\$table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();\n            \$table->foreignId('inspector_id')->constrained('users')->cascadeOnDelete();\n            \$table->dateTime('inspection_date');\n            \$table->string('room_condition');\n            \$table->text('missing_items')->nullable();\n            \$table->text('damages')->nullable();\n            \$table->decimal('extra_charge', 15, 2)->default(0);\n            \$table->text('notes')->nullable();",
    'create_food_categories_table' => "\$table->string('name');",
    'create_food_menus_table' => "\$table->foreignId('category_id')->constrained('food_categories')->cascadeOnDelete();\n            \$table->string('menu_name');\n            \$table->decimal('price', 15, 2);",
    'create_food_orders_table' => "\$table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();\n            \$table->dateTime('order_date');\n            \$table->string('status')->default('Pending');",
    'create_food_order_items_table' => "\$table->foreignId('order_id')->constrained('food_orders')->cascadeOnDelete();\n            \$table->foreignId('menu_id')->constrained('food_menus')->cascadeOnDelete();\n            \$table->integer('qty');\n            \$table->decimal('price', 15, 2);",
    'create_laundry_services_table' => "\$table->string('service_name');\n            \$table->decimal('price', 15, 2);",
    'create_laundry_requests_table' => "\$table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();\n            \$table->dateTime('request_date');\n            \$table->string('status')->default('Pending');",
    'create_laundry_request_items_table' => "\$table->foreignId('laundry_request_id')->constrained('laundry_requests')->cascadeOnDelete();\n            \$table->foreignId('service_id')->constrained('laundry_services')->cascadeOnDelete();\n            \$table->integer('qty');\n            \$table->decimal('price', 15, 2);",
    'create_invoices_table' => "\$table->string('invoice_number')->unique();\n            \$table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();\n            \$table->decimal('subtotal', 15, 2)->default(0);\n            \$table->decimal('tax', 15, 2)->default(0);\n            \$table->decimal('grand_total', 15, 2)->default(0);\n            \$table->string('status')->default('Unpaid');",
    'create_invoice_items_table' => "\$table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();\n            \$table->string('item_type');\n            \$table->string('description');\n            \$table->integer('qty');\n            \$table->decimal('price', 15, 2);\n            \$table->decimal('total', 15, 2);",
    'create_payments_table' => "\$table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();\n            \$table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();\n            \$table->string('payment_method');\n            \$table->decimal('amount', 15, 2);\n            \$table->dateTime('payment_date');\n            \$table->string('status')->default('Paid');",
    'create_room_status_logs_table' => "\$table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();\n            \$table->string('old_status');\n            \$table->string('new_status');\n            \$table->foreignId('changed_by')->constrained('users')->cascadeOnDelete();",
    'create_audit_logs_table' => "\$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();\n            \$table->string('module');\n            \$table->string('action');\n            \$table->text('description');",
];

foreach ($migrations as $file) {
    $content = file_get_contents($file);
    foreach ($schemas as $key => $schema) {
        if (strpos($file, $key) !== false) {
            $replacement = "\$table->id();\n            $schema\n            \$table->timestamps();";
            $content = preg_replace('/\$table->id\(\);\s*\$table->timestamps\(\);/', $replacement, $content);
            file_put_contents($file, $content);
        }
    }
}
echo "Migrations updated!\n";
