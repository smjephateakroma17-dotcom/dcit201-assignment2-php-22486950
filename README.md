# DCIT 201 Assignment 2 - PHP

## Student Information

**Name:** Jephate Akroma Sam  
**Student ID:** 22486950  
**Course:** DCIT 201 - Programming I  
**Assignment:** Assignment 2 - PHP

## GitHub Repository

[Insert your public GitHub repository link here]

## Project Structure

- `q1-encapsulation` - Student Academic Record
- `q2-inheritance` - Campus Shop Products
- `q3-polymorphism` - Checkout Payment Methods
- `q4-abstraction` - Report Exporters

## How to Run

I used PHP through XAMPP.

Open PowerShell in the main assignment folder and enter:

```powershell
$env:Path += ";C:\xampp\php"
```

To run each question, enter its folder and type `php index.php`.

For example:

```powershell
cd q1-encapsulation
php index.php
```

Repeat the same steps for `q2-inheritance`, `q3-polymorphism` and `q4-abstraction`.

---

## Question 1: Encapsulation

This question uses a StudentRecord class to keep student information and scores.

### Explanation

Private means that a property can only be accessed inside its class. Readonly means that a property can be read but cannot be changed after it is created.

The student ID is public and readonly because other parts of the program need to read it, but it should not be changed. The scores are private because they should only be added or managed through the class methods. This helps prevent wrong changes.

### Output

```text
Student Name: Jephate Akroma Sam
Student ID: 22486950

--- Adding Course Scores ---
DCIT 201: bool(true)
DCIT 211 (invalid score): bool(false)
Invalid course code: bool(false)

--- Testing Duplicate Course ---
Adding DCIT 201 again: bool(false)

--- Academic Results ---
Course Count: 1
Average Score: 85
Grade for DCIT 201: A
Grade for DCIT 211: N/A

--- Testing Empty Name ---
Error: Name cannot be empty.

--- Testing Private Property ---
Private property protected: Cannot access private property StudentRecord::$scores

--- Testing Readonly Student ID ---
Readonly property protected: Cannot modify readonly property StudentRecord::$studentId
```

---

## Question 2: Inheritance

This question uses Product as the parent class. FoodItem and ElectronicItem inherit from Product, while SmartPhone inherits from ElectronicItem.

### Explanation

SmartPhone can use `$this->name` because name is protected. Protected properties can be used by child classes.

SmartPhone cannot directly use `$this->sku` because SKU is private. Private properties can only be accessed inside the class where they were created. The getSku() method allows the SKU to be accessed safely.

Trying to override the final getSku() method causes a PHP fatal error because final methods cannot be overridden by child classes.

### Output

```text
--- Food Items ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-10
Expired: Yes
Milk Powder (FD-002) - GHS 85.00 | Expiry Date: 2027-06-15
Expired: No

--- Electronic Item ---
Samsung Television (EL-001) - GHS 2,500.00 | Warranty: 24 months

--- Smartphone ---
Samsung Galaxy S25 (EL-002) - GHS 5,000.00 | Warranty: 24 months | Storage: 256 GB

--- Testing Smartphone Discount ---
Price after 10% discount: GHS 4,500.00

--- Testing Inheritance ---
Is Smartphone a Product? bool(true)
Is Smartphone an ElectronicItem? bool(true)
SmartPhone parent class: ElectronicItem

--- Testing Private SKU Access ---
Smartphone SKU: EL-002
```

---

## Question 3: Polymorphism

This question uses the PaymentMethod interface for MobileMoney, CardPayment, CashPayment and BankTransfer.

### Explanation

The checkout() function accepts any payment object that follows the PaymentMethod interface. Each payment class has its own way of calculating the fee and displaying its name.

To add a gift voucher, I would create a new GiftVoucher class that implements PaymentMethod. I would not need to change the checkout() function because it can already accept different payment methods.

### Output

```text
--- Creating Payment Methods ---

--- Checkout Results ---
Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
-------------------------
Payment Method: Card Payment ending in 5678
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
-------------------------
Payment Method: Cash Payment
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
-------------------------
Payment Method: Bank Transfer (Ecobank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
-------------------------
Total Fees Collected: GHS 10.50

--- Testing Invalid Mobile Money Number ---
Error: Phone number must contain 10 digits and start with 0.
```

---

## Question 4: Abstraction

This question uses an interface, a trait and an abstract class to create CSV and Markdown reports.

### Explanation

The export() method is final because the main steps of exporting should remain the same for every report. The formatHeader() and formatRow() methods are abstract because each exporter must provide its own way of formatting the report.

The interface sets the methods that a class must have. The abstract class contains shared code for the exporters. The trait allows the stamp() method to be reused.

### Output

```text
--- CSV Report Content ---
Student ID,Name,Course,Score
22486950,Jephate Akroma Sam,DCIT 201,85
22486951,Student Two,DCIT 211,78
22486952,Student Three,DCIT 209,90
Total Records: 3
Generated on 2026-12-28

--- Markdown Report Content ---
# Student Academic Report
| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22486950 | Jephate Akroma Sam | DCIT 201 | 85 |
| 22486951 | Student Two | DCIT 211 | 78 |
| 22486952 | Student Three | DCIT 209 | 90 |
Total Records: 3
Generated on 2026-12-28

--- Saving CSV Report ---
CSV saved successfully.

--- Saving Markdown Report ---
Markdown saved successfully.

--- Testing Abstract Class ---
Abstract class protected: Cannot instantiate abstract class ReportExporter
```

## AI Usage

I used ChatGPT for explanations, code guidance and help with fixing errors during the assignment. I tested the programs and checked the results while working on the assignment.

