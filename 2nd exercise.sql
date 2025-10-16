CREATE TABLE Products(
    ProdID int PRIMARY KEY AUTO_INCREMENT,
    ProName varchar(50),
    Price decimal(12,2),
    Status varchar(15) DEFAULT 'Available',
    qty SMALLINT DEFAULT 1,
    Discount decimal(12,2)
)

--------------------------------------------------------
ALTER TABLE Products
Drop Column Discount

--------------------------------------------------------
ALTER TABLE Products
MODIFY Price decimal(12,4)

--------------------------------------------------------
ALTER TABLE users
Add Date_Updated datetime DEFAULT now() ON UPDATE now()

--------------------------------------------------------
