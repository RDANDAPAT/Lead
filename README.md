📌 Laravel Lead & Notes Management

This project is a simple Lead & Notes management system built using Laravel (latest version) as part of an interview task.

🚀 Features

Create a Lead

List all Leads

View a single Lead with its Notes

Add Notes to a Lead

🗄️ Database Structure
Leads Table

id

name (string)

email (string)

phone (string)

status (New, Contacted, Closed)

timestamps

Notes Table

id

lead_id (foreign key)

note (text)

timestamps

🔗 Relationships

Lead → hasMany Notes

Note → belongsTo Lead

✅ Validation Rules

name → required

email → valid email format

phone → numeric, minimum 10 digits

note → required

🛠️ Tech Stack

Laravel (Latest)

PHP 8+

MySQL

Blade Templates

Bootstrap 5

⚙️ Setup Instructions

Follow the steps below to run the project locally.

1️⃣ Clone the Repository
git clone https://github.com/RDANDAPAT/Lead.git
cd Lead

2️⃣ Install Dependencies
composer install

3️⃣ Create Environment File
cp .env.example .env

4️⃣ Configure Database

Update the following in your .env file:

DB_DATABASE=lead_db
DB_USERNAME=root
DB_PASSWORD=


(Create the database manually if not created.)

5️⃣ Generate Application Key
php artisan key:generate

6️⃣ Run Migrations
php artisan migrate

7️⃣ Start Development Server
php artisan serve


Now open:

http://127.0.0.1:8000/leads

📂 Project Structure Highlights

app/Models/Lead.php

app/Models/Note.php

app/Http/Controllers/LeadController.php

resources/views/leads/

database/migrations/

📌 Usage

Visit /leads to see all leads

Click Add Lead to create a new lead

Click View to see lead details and notes

Add notes directly from the lead detail page

📤 Submission

Code pushed to GitHub

Public repository link shared for evaluation

👤 Author

Rahul Dandapat
Laravel / PHP Developer

⭐ Notes for Interviewer

Clean MVC architecture

Proper validation and relationships

Indexed database columns

Simple, readable UI using Bootstrap

If you want, I can also:

Review your repo before submission

Add screenshots section

Convert to API-based submission

Add test cases

Just tell me 👍
