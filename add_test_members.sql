-- Make sure we're using the right database
USE managemembers;

-- Clear out the members table first
TRUNCATE TABLE members;

-- Insert test members
INSERT INTO members (firstName, lastName, fullName, gender, email, address, phone, status, membershipType, membershipDuration, totalAmount, joinDate, nextBillingDate, expiryDate)
VALUES 
('John', 'Doe', 'John Doe', 'Male', 'john@example.com', '123 Main St, Anytown', '555-123-4567', 'Active', 'Standard', 3, 150.00, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 MONTH), DATE_ADD(CURDATE(), INTERVAL 3 MONTH)),
('Jane', 'Smith', 'Jane Smith', 'Female', 'jane@example.com', '456 Oak Ave, Sometown', '555-987-6543', 'Active', 'Premium', 6, 480.00, DATE_SUB(CURDATE(), INTERVAL 1 MONTH), DATE_ADD(CURDATE(), INTERVAL 4 MONTH), DATE_ADD(CURDATE(), INTERVAL 5 MONTH)),
('Robert', 'Johnson', 'Robert Johnson', 'Male', 'robert@example.com', '789 Pine Blvd, Othertown', '555-456-7890', 'Inactive', 'Basic', 1, 30.00, DATE_SUB(CURDATE(), INTERVAL 2 MONTH), DATE_SUB(CURDATE(), INTERVAL 1 MONTH), DATE_SUB(CURDATE(), INTERVAL 1 WEEK));

-- Verify insertion
SELECT * FROM members; 