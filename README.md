Case Study 2: Volunteer Assignment Information System

Time limit: Two hours
Technology: Basic HTML, PHP, MySQL, and PDO
Project folder: volunteer-assignment-system
Database: volunteer_assignment_db
Main table: assignments
Complete this assigned case using the standard development guide. Use plain HTML; CSS is optional. Your goal is a working create, list, view, edit, and delete system.
Situation and Problem to Solve
A community organization records volunteer assignments on paper. The coordinator needs to look up a volunteer's assigned task, correct its details, and mark the assignment as released while keeping a record of it.
Build a Volunteer Assignment Information System. One row represents one volunteer assigned to one task during a stated service period. Enter the volunteer and assignment details directly into this table.
Required Tasks
• Create: Record a volunteer number, volunteer name, assignment name, service period, and status.
• View: List assignments and open the complete details of one assignment.
• Edit: Correct assignment details or change the status.
• Delete: Remove an assignment entered by mistake after confirmation.
• Problem rule: Require all fields. Status must be either Assigned or Released. Use a dropdown and also check the allowed values in PHP. Releasing changes the status and keeps the record.
Standard Project Structure
Use this exact folder name and the shared eight-file standard:
volunteer-assignment-system/
├── config.php
├── index.php
├── create.php
├── view.php
├── edit.php
├── delete.php
├── database.sql
└── README.md
Form Fields to Use
Use the same fields on the create and edit forms. Match each HTML input's name to the column name below. All fields are required.
Column / input name	Suggested HTML control	Purpose
volunteer_number	Text, maximum 30 characters	Volunteer number
volunteer_name	Text, maximum 100 characters	Volunteer's full name
assignment_name	Text, maximum 100 characters	Assigned community task
service_period	Text, maximum 50 characters	Service period, entered as text
status	Select: Assigned or Released	Current assignment status

MySQL generates id automatically. Display it in lists and detail pages; use it to identify the record when editing or deleting.
Validation guidance: Use a dropdown for status and check the submitted value against the two allowed strings in PHP. Releasing an assignment updates its status; deletion removes a mistaken entry.
How to Develop This System
Follow the detailed steps in the standard development guide. Use these case-specific assignments:
File	Your development task
database.sql	Copy the schema below and add at least three fictional sample records to assignments. Import the file before developing the pages.
config.php	Use the shared PDO connection template and set $dbName = 'volunteer_assignment_db';. Set the local credentials supplied by your instructor.
index.php	Select rows from assignments and show id, volunteer_number, volunteer_name, assignment_name, service_period, status. Add an Add New link and row-specific View, Edit, and Delete links.
view.php	Read the requested ID and display all fields from that row in assignments, with a Back link.
create.php	Build the labeled form above, validate it in PHP, and insert volunteer_number, volunteer_name, assignment_name, service_period, status using a prepared statement.
edit.php	Load the existing values, include a hidden ID, validate POST input, and update only that ID. Allow the status to change from Assigned to Released while retaining the assignment ID.
delete.php	Display the volunteer name and assignment before asking for confirmation. Delete only after a POST confirmation; include a Cancel link.
README.md	Explain how to import database.sql, set config.php, and open http://localhost/volunteer-assignment-system/index.php.

Apply the case rules to both create and edit. Use POST for changes, prepared statements for submitted values, and escaped text when displaying saved values. Follow the shared guide for redirects and handling invalid or missing IDs.
Database: volunteer_assignment_db
Save this schema in database.sql:
CREATE DATABASE IF NOT EXISTS volunteer_assignment_db;
USE volunteer_assignment_db;

CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_number VARCHAR(30) NOT NULL,
    volunteer_name VARCHAR(100) NOT NULL,
    assignment_name VARCHAR(100) NOT NULL,
    service_period VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
);
Sample record: Volunteer Number: VOL-001; Volunteer Name: Riley Mendoza; Assignment: Community Cleanup; Service Period: November 2026; Status: Assigned.
Check Your Solution
1. Create the sample assignment and confirm all fields appear on its detail page.
2. Change the status to Released. Confirm the row remains in the list with the new status.
3. Submit an empty assignment name or a status other than the two allowed values. Confirm PHP rejects it.
4. Delete a mistaken assignment after confirmation. Confirm other assignments remain.
Submission
Submit volunteer-assignment-system.zip containing the eight required files and at least three fictional sample records in database.sql. Follow the two-hour schedule, common checks, and 100-point rubric.
