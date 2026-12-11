# student-registration
Student course registration project

<img width="1902" height="701" alt="image" src="https://github.com/user-attachments/assets/09cd4f5f-84ef-491f-849b-b68c87d52283" />


<img width="1883" height="855" alt="image" src="https://github.com/user-attachments/assets/bb300a1a-9ab1-4707-8db1-80164e7253d0" />

# AWS Student Registration Application – DynamoDB & S3

A cloud-based Student Registration and Management Application built with **PHP, Amazon EC2, Amazon DynamoDB and Amazon S3**.

This project shows how to deploy a PHP web application on an AWS EC2 instance, store student information in Amazon DynamoDB, and securely upload and retrieve student documents using Amazon S3.

![AWS](https://img.shields.io/badge/AWS-EC2%20%7C%20DynamoDB%20%7C%20S3-orange)
![PHP](https://img.shields.io/badge/PHP-8.x-blue)
![Apache](https://img.shields.io/badge/Web%20Server-Apache-red)
![Region](https://img.shields.io/badge/Region-ap--south--1-green)

---

## Table of Contents

1. [Project Overview](#project-overview)
2. [Project Objectives](#project-objectives)
3. [AWS Services Used](#aws-services-used)
4. [Technology Stack](#technology-stack)
5. [Application Architecture](#application-architecture)
6. [Application Features](#application-features)
7. [Project Structure](#project-structure)
8. [Application Workflow](#application-workflow)
9. [AWS Infrastructure Setup](#aws-infrastructure-setup)
10. [IAM Role and Permissions](#iam-role-and-permissions)
11. [Application Configuration](#application-configuration)
12. [Deployment on Amazon EC2](#deployment-on-amazon-ec2)
13. [Database Design](#database-design)
14. [Document Storage](#document-storage)
15. [Testing the Application](#testing-the-application)
16. [Troubleshooting](#troubleshooting)
17. [Security Best Practices](#security-best-practices)
18. [Future Enhancements](#future-enhancements)
19. [Author](#author)
20. [License](#license)

---

## Project Overview

ABC College wants an online Student Registration Application where students can submit their personal information and upload their educational documents. The college also needs an administration interface where registered student information can be viewed and managed.

The solution uses AWS cloud services:

- The application is hosted on an **Amazon EC2** instance running **Apache** and **PHP**.
- Student information is stored in **Amazon DynamoDB**.
- Uploaded student documents are stored in **Amazon S3**.

### Business Scenario

ABC College wants to:

- Register students through an online web application.
- Collect student information such as name, email, phone number and course.
- Upload student documents such as resumes, ID proofs and educational certificates.
- Store student information in a scalable NoSQL database.
- Store uploaded documents securely in cloud object storage.
- Retrieve and display registered student information.
- Allow administrators to search, view, edit and delete student records (where the corresponding management functionality is deployed).

---

## Project Objectives

- Deploy a PHP application on an AWS EC2 instance.
- Configure Apache as the web server.
- Integrate PHP with AWS services using the AWS SDK for PHP.
- Store student records in Amazon DynamoDB.
- Upload student documents to Amazon S3.
- Retrieve student records from DynamoDB.
- Generate temporary pre-signed S3 URLs to access uploaded documents.
- Understand how multiple AWS services communicate with each other.

---

## AWS Services Used

| AWS Service | Purpose |
|---|---|
| Amazon EC2 | Hosts the PHP application |
| Amazon DynamoDB | Stores student registration information |
| Amazon S3 | Stores uploaded student documents |
| AWS IAM | Manages permissions for accessing AWS services |
| Amazon VPC | Provides the network infrastructure for EC2 |
| Security Groups | Control inbound and outbound network traffic |

### Why These Services?

| Service | Reason |
|---|---|
| **Amazon EC2** | Provides virtual servers in the AWS cloud to run Apache, PHP and the application files. |
| **Amazon DynamoDB** | Fully managed NoSQL database – stores student details without managing database servers. |
| **Amazon S3** | Object storage for uploaded documents such as PDF and image files. |
| **AWS IAM** | An EC2 IAM role lets the application access DynamoDB and S3 without hardcoded access keys. |

---

## Technology Stack

| Technology | Usage |
|---|---|
| HTML5 | Application structure |
| CSS3 | Application styling |
| JavaScript | Client-side validation and interactions |
| PHP | Backend application logic |
| Apache HTTP Server | Web server |
| AWS SDK for PHP | Communication with AWS services |
| Amazon DynamoDB | Student record storage |
| Amazon S3 | Document storage |
| Composer | PHP dependency management |
| Git & GitHub | Source code management |

---

## Application Architecture

```text
                  STUDENT / ADMIN
                         |
                    Web Browser
                         |
                    HTTP Request
                         v
                +------------------+
                |    Amazon EC2    |
                |  Apache Server   |
                |   PHP Runtime    |
                |   Application    |
                +------------------+
                         |
                  AWS SDK for PHP
                         |
              +----------+----------+
              |                     |
              v                     v
      +---------------+     +---------------+
      |    Amazon     |     |   Amazon S3   |
      |   DynamoDB    |     |               |
      |               |     |    Student    |
      |    Student    |     |   Documents   |
      |    Details    |     |               |
      +---------------+     +---------------+
```

<img width="1187" height="932" alt="image" src="https://github.com/user-attachments/assets/744dc48f-193f-4d69-9842-8b36ce94f2eb" />


### How It Works

1. The student opens the registration website in a web browser.
2. The request reaches the Apache web server running on Amazon EC2.
3. Apache serves the application files.
4. PHP processes the student registration form.
5. The AWS SDK for PHP communicates with Amazon S3 and DynamoDB.
6. The uploaded document is stored in Amazon S3.
7. Student information and the S3 document reference are stored in DynamoDB.
8. The administrator retrieves student information through the application.
9. The application generates temporary pre-signed URLs to access documents in S3.

---

## Application Features

### Student Registration

Students can submit:

- Student Name
- Email Address
- Mobile Number
- Course
- Student Document

Available courses: **AWS Cloud Computing**, **Python**, **Java**, **DevOps**.

### Document Upload

| File Format | Supported |
|---|---|
| PDF | ✅ Yes |
| JPG / JPEG | ✅ Yes |
| PNG | ✅ Yes |

- Maximum document size: **5 MB**
- The backend validates the file type and size before uploading to S3.

### Student ID Generation

Every new registration receives a unique Student ID, for example: `STU-a1b2c3d4`

### Student Records Management

The student listing displays:

- Student ID
- Student Name
- Email
- Phone Number
- Course
- Registration Date
- Uploaded Document

### Document Access

- Documents are stored in a **private** S3 bucket.
- The application generates **pre-signed URLs** for temporary access.
- URLs are valid for **15 minutes**.

---

## Project Structure

```text
student-app-db/
├── index.html
├── save.php
├── students.php
├── composer.json
├── composer.lock
├── vendor/
├── student-registration/
└── README.md
```

| File / Directory | Description |
|---|---|
| `index.html` | Student administration dashboard and registration interface |
| `save.php` | Processes registration data, uploads documents to S3 and saves records in DynamoDB |
| `students.php` | Retrieves student records and displays them in a table; also provides JSON output for the dashboard |
| `composer.json` | Defines PHP dependencies |
| `composer.lock` | Locks exact dependency versions |
| `vendor/` | Composer-installed PHP libraries, including the AWS SDK |
| `student-registration/` | Additional project directory |

---

## Application Workflow

| Step | Action | Details |
|---|---|---|
| 1 | Student opens the website | Registration page loads in the browser |
| 2 | Student enters details | Personal information and course selection |
| 3 | Student uploads a document | PDF, JPG or PNG (max 5 MB) |
| 4 | PHP processes the request | `save.php` validates input and file, generates a Student ID and an S3 object key |
| 5 | Document uploaded to S3 | AWS SDK uploads the file to the configured bucket |
| 6 | Details saved in DynamoDB | Student details and document reference are stored |
| 7 | Registration success | Success message with the generated Student ID |
| 8 | View registered students | `students.php` reads DynamoDB and generates temporary S3 URLs |

Example S3 object structure:

```text
abc-college-student-documents/
└── students/
    └── STU-a1b2c3d4/
        └── 8f9a7b6c5d4e3f21.pdf
```

---

## AWS Infrastructure Setup

Create the following AWS resources before deploying the application.

### Step 1: Create an EC2 Instance

1. Sign in to the AWS Management Console.
2. Open the **EC2** service.
3. Click **Launch instance**.
4. Select an **Amazon Linux** AMI.
5. Choose an instance type.
6. Configure a key pair.
7. Configure the security group (see below).
8. Launch the instance.

**Security Group – Inbound Rules**

| Type | Protocol | Port | Source |
|---|---|---|---|
| SSH | TCP | 22 | My IP |
| HTTP | TCP | 80 | 0.0.0.0/0 |

> **Note:** For production, use HTTPS on port 443 and restrict administrative access.

### Step 2: Create a DynamoDB Table

1. Open **Amazon DynamoDB** → **Tables** → **Create table**.
2. Enter the following details:

| Configuration | Value |
|---|---|
| Table Name | `StudentDetails` |
| Partition Key | `StudentID` |
| Partition Key Type | String |
| Sort Key | Not required |

3. Click **Create table**.

The application uses the table `StudentDetails` in the `ap-south-1` Region.

### Step 3: Create an S3 Bucket

1. Open **Amazon S3** → **Create bucket**.
2. Bucket name: `abc-college-student-documents`
3. Region: `ap-south-1`
4. Keep **Block Public Access** enabled.
5. Click **Create bucket**.

> **Note:** Bucket names must be globally unique. If you use a different name, update the PHP configuration.

---

## IAM Role and Permissions

The EC2 instance needs permission to access DynamoDB and S3. Instead of storing AWS access keys in PHP files, attach an IAM role to the instance.

### Required Permissions

| Service | Actions |
|---|---|
| Amazon DynamoDB | `dynamodb:PutItem`, `dynamodb:Scan` |
| Amazon S3 | `s3:PutObject`, `s3:GetObject`, `s3:DeleteObject` |

Restrict these permissions to the specific DynamoDB table and S3 bucket.

### Sample IAM Policy

```json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Effect": "Allow",
      "Action": ["dynamodb:PutItem", "dynamodb:Scan"],
      "Resource": "arn:aws:dynamodb:ap-south-1:YOUR_ACCOUNT_ID:table/StudentDetails"
    },
    {
      "Effect": "Allow",
      "Action": ["s3:PutObject", "s3:GetObject", "s3:DeleteObject"],
      "Resource": "arn:aws:s3:::abc-college-student-documents/*"
    }
  ]
}
```

### Create and Attach the Role

1. Open **IAM** → **Roles** → **Create role**.
2. Trusted entity: **AWS service**.
3. Use case: **EC2**.
4. Attach the permissions policy.
5. Create the role.
6. Open **EC2** and select your instance.
7. Choose **Actions → Security → Modify IAM role**.
8. Attach the created role.

The AWS SDK automatically uses the instance role credentials when no credentials are hardcoded.

---

## Application Configuration

Update the AWS settings in `save.php` and `students.php` if your resource names or Region differ.

**save.php**

```php
$region     = 'ap-south-1';
$bucketName = 'abc-college-student-documents';
$tableName  = 'StudentDetails';
```

**students.php**

```php
$region    = 'ap-south-1';
$tableName = 'StudentDetails';
```

**composer.json**

```json
{
    "require": {
        "aws/aws-sdk-php": "^3.413"
    }
}
```

---

## Deployment on Amazon EC2

### Step 1: Connect to EC2

```bash
ssh -i your-key.pem ec2-user@YOUR_EC2_PUBLIC_IP
```

### Step 2: Install and Start Apache

```bash
sudo dnf update -y
sudo dnf install httpd -y
sudo systemctl start httpd
sudo systemctl enable httpd
sudo systemctl status httpd
```

### Step 3: Install PHP

```bash
sudo dnf install php php-cli php-common php-mbstring php-xml php-fpm php-gd php-intl -y
php -v
php -m | grep -i fileinfo
```

### Step 4: Install Composer

Follow the official instructions at <https://getcomposer.org/download/>, then verify:

```bash
composer --version
```

### Step 5: Install Git

```bash
sudo dnf install git -y
```

### Step 6: Clone the Repository

```bash
cd /var/www/html
sudo git clone https://github.com/parimallpradhan/student-app-db.git
cd student-app-db
```

### Step 7: Install AWS SDK Dependencies

```bash
composer install
```

This installs the dependencies listed in `composer.lock`.

### Step 8: Configure File Permissions

```bash
sudo chown -R ec2-user:apache /var/www/html/student-app-db
sudo find /var/www/html/student-app-db -type d -exec chmod 755 {} \;
sudo find /var/www/html/student-app-db -type f -exec chmod 644 {} \;
```

### Step 9: Verify AWS Resources

- [ ] DynamoDB table `StudentDetails` exists
- [ ] S3 bucket exists
- [ ] Both resources are in `ap-south-1`
- [ ] The IAM role is attached to the EC2 instance
- [ ] The IAM role has the required permissions

### Step 10: Restart Apache

```bash
sudo systemctl restart httpd
```

### Step 11: Access the Application

```text
http://YOUR_EC2_PUBLIC_IP/student-app-db/
```

---

## Database Design

**Service:** Amazon DynamoDB  **Table:** `StudentDetails`

| Key | Attribute | Type |
|---|---|---|
| Partition Key | `StudentID` | String |

### Example Item

```json
{
    "StudentID": "STU-a1b2c3d4",
    "Name": "Rahul Sharma",
    "Email": "rahul@example.com",
    "Phone": "9876543210",
    "Course": "AWS Cloud Computing",
    "DocumentBucket": "abc-college-student-documents",
    "DocumentKey": "students/STU-a1b2c3d4/document.pdf",
    "DocumentType": "application/pdf",
    "DocumentName": "resume.pdf",
    "RegisteredAt": "2026-12-11 10:30:00"
}
```

### Attribute Reference

| Attribute | Description |
|---|---|
| `StudentID` | Unique identifier for each student |
| `Name` | Student's full name |
| `Email` | Student email address |
| `Phone` | Student mobile number |
| `Course` | Selected course |
| `DocumentBucket` | Name of the S3 bucket |
| `DocumentKey` | S3 object key |
| `DocumentType` | Uploaded document MIME type |
| `DocumentName` | Original uploaded filename |
| `RegisteredAt` | Registration date and time |

> **Important:** The document itself is not stored in DynamoDB – only its S3 location and metadata.

---

## Document Storage

**Service:** Amazon S3  **Bucket:** `abc-college-student-documents`

- Supported formats: PDF, JPG, JPEG, PNG
- Maximum file size: 5 MB

### Object Key Structure

```text
students/STUDENT_ID/UNIQUE_FILENAME
```

Example: `students/STU-a1b2c3d4/8f9a7b6c5d4e3f21.pdf`

### Upload Process

1. Student selects a document.
2. PHP validates the document.
3. The application generates a unique S3 key.
4. The AWS SDK uploads the document to S3.
5. The bucket name and object key are saved in DynamoDB.

### Retrieval Process

1. The application reads student records from DynamoDB.
2. It gets the S3 bucket and object key.
3. It generates a pre-signed URL (valid for 15 minutes).
4. The administrator opens the document using the temporary URL.

---

## Testing the Application

| # | Test Case | Steps | Expected Result |
|---|---|---|---|
| 1 | Open the application | Open `http://YOUR_EC2_PUBLIC_IP/student-app-db/` | Student administration interface loads |
| 2 | Register a student | Fill in valid details and submit | Student ID generated, success message shown |
| 3 | Verify DynamoDB record | DynamoDB → `StudentDetails` → Explore table items | New student record is visible |
| 4 | Verify S3 document | S3 → bucket → `students/` | Document is under the Student ID folder |
| 5 | View registered students | Open `/student-app-db/students.php` | Registered students are listed |
| 6 | View uploaded document | Click the document link | Document opens via pre-signed URL |

---

## Troubleshooting

| Issue | Possible Solution |
|---|---|
| Apache page not loading | Check Apache status and Security Group HTTP rule |
| PHP file displayed as text | Verify PHP installation and Apache PHP integration |
| AWS SDK class not found | Run `composer install` and check `vendor/autoload.php` |
| Access Denied from DynamoDB | Verify the EC2 IAM role and DynamoDB permissions |
| S3 Access Denied | Verify bucket permissions and IAM policy |
| Table not found | Verify the DynamoDB table name and Region |
| Bucket not found | Verify the S3 bucket name and Region |
| Document upload failing | Check PHP upload limits, file size, MIME type and S3 permissions |
| Students not displaying | Check `students.php` and the DynamoDB Scan permission |
| Document link expired | Refresh the listing to generate a new pre-signed URL |

### Useful Commands

```bash
# Apache status
sudo systemctl status httpd

# Apache error log
sudo tail -f /var/log/httpd/error_log

# Apache access log
sudo tail -f /var/log/httpd/access_log

# Installed PHP modules
php -m
```

---

## Security Best Practices

1. Use IAM roles instead of hardcoded AWS access keys.
2. Keep the S3 bucket private.
3. Enable S3 Block Public Access.
4. Restrict IAM permissions to the required resources.
5. Use HTTPS instead of HTTP.
6. Validate and sanitize all user inputs.
7. Validate uploaded files by MIME type and file size.
8. Avoid exposing internal application errors to end users.
9. Enable S3 encryption and data protection controls.
10. Use backups and monitoring for important student records.
11. Implement administrator authentication and authorization.
12. Protect management operations against CSRF and unauthorized requests.

---

## Future Enhancements

- [ ] Administrator login and authentication
- [ ] Role-based access control
- [ ] Student profile editing
- [ ] Student record deletion with document cleanup
- [ ] Bulk student registration
- [ ] Pagination for large datasets
- [ ] Advanced search and filtering
- [ ] Student document preview
- [ ] Email notifications after registration
- [ ] CloudWatch monitoring and logging
- [ ] HTTPS using SSL certificates
- [ ] Automated deployment using CI/CD pipelines

---

## Author

**Parimal Pradhan**

- GitHub: [parimallpradhan](https://github.com/parimallpradhan)
- Repository: [student-app-db](https://github.com/parimallpradhan/student-app-db)

---

## License

This project is intended for educational and demonstration purposes.
