CREATE TABLE IF NOT EXISTS purchase_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    form_type VARCHAR(50) NOT NULL DEFAULT 'form_01_tndn',
    report_date DATE NOT NULL,
    tax_code VARCHAR(30) NOT NULL,
    company_name VARCHAR(255) NOT NULL,
    company_address VARCHAR(255) NOT NULL,
    purchase_location VARCHAR(255) NOT NULL,
    buyer_manager VARCHAR(255) NOT NULL,
    director_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_form_type (form_type),
    INDEX idx_tax_code (tax_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS purchase_report_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id INT NOT NULL,
    item_date DATE NOT NULL,
    seller_name VARCHAR(255) NOT NULL,
    seller_address VARCHAR(255) NOT NULL,
    seller_id_no VARCHAR(30) NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    quantity DECIMAL(12,2) NOT NULL,
    unit_price DECIMAL(15,2) NOT NULL,
    note VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_purchase_report FOREIGN KEY (report_id) REFERENCES purchase_reports(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payment_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_date DATE NOT NULL,
    unit_name VARCHAR(255) NOT NULL,
    department_name VARCHAR(255) NOT NULL,
    receiver_name VARCHAR(255) NOT NULL,
    employee_name VARCHAR(255) NOT NULL,
    employee_department VARCHAR(255) NOT NULL,
    amount_text VARCHAR(255) NOT NULL,
    signer_left VARCHAR(255) NOT NULL,
    signer_right VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payment_request_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    doc_symbol VARCHAR(100) DEFAULT '',
    doc_number VARCHAR(100) DEFAULT '',
    doc_date DATE NULL,
    tax_code VARCHAR(50) DEFAULT '',
    content VARCHAR(500) NOT NULL,
    pre_tax_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    vat_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payment_request FOREIGN KEY (request_id) REFERENCES payment_requests(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payment_vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voucher_date DATE NOT NULL,
    voucher_no VARCHAR(100) DEFAULT '',
    unit_name VARCHAR(255) NOT NULL,
    department_name VARCHAR(255) NOT NULL,
    receiver_name VARCHAR(255) NOT NULL,
    receiver_address VARCHAR(255) NOT NULL,
    reason VARCHAR(500) NOT NULL,
    amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    amount_text VARCHAR(255) NOT NULL,
    attached_docs VARCHAR(255) DEFAULT '',
    director_name VARCHAR(255) NOT NULL,
    chief_accountant_name VARCHAR(255) NOT NULL,
    cashier_name VARCHAR(255) NOT NULL,
    creator_name VARCHAR(255) NOT NULL,
    receiver_sign_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
