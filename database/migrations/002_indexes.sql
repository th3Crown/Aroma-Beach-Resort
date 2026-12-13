CREATE INDEX idx_res_status_created ON reservations (status, created_at);
CREATE INDEX idx_res_checkin ON reservations (check_in);
CREATE INDEX idx_pay_status_paid ON payments (status, paid_at);
