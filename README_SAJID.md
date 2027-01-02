# KenaKata BD — Sajid-এর অংশ (README_SAJID.md)

## তোমার অংশে কী কী আছে
তুমি শপিং কার্ট, কাস্টমার রেজিস্ট্রেশন, লাইভ ইউজারনেম চেক, **উইশলিস্ট (Wishlist)** এবং **ইউজার প্রোফাইল ও পাসওয়ার্ড আপডেট** মডিউলের দায়িত্বে আছো:

1. **Sajid Module (Sajid/):** index.php (Shopping Cart পেজ), এবং মূল index.html, cart.css, cart.js
2. **Models (Model/):** User.php, Wishlist.php
3. **Views (View/):**
   - egister.php (কাস্টমার রেজিস্ট্রেশন)
   - wishlist.php (কাস্টমারের সেভ করা প্রোডাক্ট তালিকা)
   - profile.php (প্রোফাইল তথ্য ও পাসওয়ার্ড পরিবর্তনের পেজ)
4. **Controllers (Controller/):**
   - cart_action.php (কার্টে যোগ, পরিমাণ আপডেট, রিমুভ, খালি করা)
   - alidate.php (রেজিস্ট্রেশন সার্ভার-সাইড ভ্যালিডেশন)
   - check_username.php (AJAX ইউজারনেম অ্যাভেইলেবিলিটি চেক)
   - wishlist_action.php (উইশলিস্টে যোগ ও রিমুভ করা)
   - profile_update.php (নাম/ইমেইল/ফোন/ঠিকানা ও পাসওয়ার্ড পরিবর্তন)

## আগে থেকে তৈরি Git Branch-এ কীভাবে এই কোড যোগ করবে (ধাপে ধাপে)

যেহেতু তোমাদের সবার আগে থেকেই আলাদা Git Branch তৈরি করা আছে এবং সেখানে আগের কোড Push করা আছে, তাই **নতুন branch বানাবে না** — নিজের আগের branch-এই কোড আপডেট করবে।

### ধাপ ১: নিজের প্রজেক্ট ফোল্ডারে গিয়ে Git Bash / Terminal খোলো
তোমার কম্পিউটারে যেখানে KenaKata BD প্রজেক্টটি clone করা আছে, সেই ফোল্ডারে যাও:
`ash
cd path/to/your-repo
`

### ধাপ ২: নিজের আগের Branch-এ যাও এবং সর্বশেষ কোড Pull করো
আগে দেখে নাও তোমার branch-এর নাম কী আছে:
`ash
git branch -a
`
এরপর নিজের branch-এ switch করো (নিচে <your-branch-name> এর জায়গায় তোমার নিজের branch-এর নাম বসাও):
`ash
git checkout <your-branch-name>
git pull origin <your-branch-name>
`
*(যদি অসম্পূর্ণ কোনো পরিবর্তন থাকে, আগে git status দেখে নাও।)*

### ধাপ ৩: Zip ফাইল Extract করে প্রজেক্টের Root ফোল্ডারে কপি করো
১. এই .zip ফাইলটি আলাদা একটি ফোল্ডারে Extract করো।
২. Extract করা ফোল্ডারের ভেতরের **সব ফাইল ও ফোল্ডার** (Model, View, Controller, তোমার নামের ফোল্ডার ইত্যাদি) কপি করে তোমার Git repo-এর **মূল (root) ফোল্ডারে** Paste করো।
৩. যদি আগে থেকে একই নামের কোনো ফাইল থাকে (যেমন .html, .css, .js), **Replace / Overwrite** দিয়ে দাও।
৪. **সতর্কতা:** অন্য কোনো টিমমেটের ফোল্ডার বা ফাইল মুছবে না বা পরিবর্তন করবে না। এই zip-এ শুধু তোমার অংশের ফাইলই দেওয়া আছে, তাই কারও সাথে Merge Conflict হবে না।

### ধাপ ৪: কী কী ফাইল যোগ বা আপডেট হলো তা চেক করো
`ash
git status
`
এখানে তোমার নতুন ও আপডেট হওয়া ফাইলগুলো দেখাবে (সবুজ বা লাল রঙে)। নিশ্চিত হয়ে নাও যে শুধু তোমার অংশের ফাইলগুলোই এসেছে।

### ধাপ ৫: Stage, Commit এবং Push করো
সব ফাইল stage করো:
`ash
git add .
`
(যদি .htaccess বা hidden file বাদ পড়ে কিনা সন্দেহ থাকে, git status দিয়ে আবার দেখে নাও।)

এবার commit করো:
`ash
git commit -m "Add PHP backend and database integration for my module"
`
এবার তোমার আগের branch-এ push করো:
`ash
git push origin <your-branch-name>
`

### ধাপ ৬: GitHub-এ Pull Request (PR) তৈরি ও Merge নিয়ম
১. GitHub-এ গিয়ে তোমার repository খোলো।
২. **Compare & pull request** বাটনে ক্লিক করে তোমার branch থেকে main branch-এ একটি Pull Request তৈরি করো।
৩. **গুরুত্বপূর্ণ:** Merge করার সময় **Tanvir সবার আগে** তার PR merge করবে main-এ (কারণ database.sql, uth.php, header.php, ooter.php, Database.php ও index.php তার অংশে আছে)। এরপর Abir, Sajid, Siam যেকোনো সিরিয়ালে merge করতে পারবে — কোনো conflict হবে না!

---

## XAMPP-এ লোকালভাবে রান করার নিয়ম
১. xampp/htdocs/ এর ভেতরে প্রজেক্ট ফোল্ডারটি রাখো (যেমন C:\xampp\htdocs\kenakata_bd)।
২. XAMPP Control Panel থেকে **Apache** এবং **MySQL** Start করো।
৩. ব্রাউজারে http://localhost/phpmyadmin খুলে kenakata_bd নামে একটি database তৈরি করো (অথবা সরাসরি database.sql ফাইলটি Import করো — এতে নিজেই kenakata_bd database ও ৮টি টেবিল তৈরি হয়ে যাবে)।
৪. ব্রাউজারে ওপেন করো: http://localhost/kenakata_bd/

### টেস্ট লগইন তথ্য
- **Admin:** Username dmin | Password dmin123
- **Customer:** Username ahim | Password web123
"@

 = @"
# KenaKata BD — Tanvir-এর অংশ (README_TANVIR.md)

## তোমার অংশে কী কী আছে
তুমি পুরো প্রজেক্টের মূল কাঠামো, ডাটাবেস কানেকশন, হোম পেজ, প্রোডাক্ট ডিটেইল পেজ, লগইন-লগআউট ভ্যালিডেশন, এবং ফিডব্যাক/কন্টাক্ট মডিউলের দায়িত্বে আছো:

1. **Core & Database:** .htaccess, index.php, database.sql, uth.php, README.md
2. **Tanvir Module (Tanvir/):** index.php, product.php, এবং মূল index.html, product.html, styles.css, script.js, products.js, product.js, README.md
3. **Models (Model/):** Database.php, Authentication.php, Message.php
4. **Views (View/):** header.php, ooter.php, login.php
5. **Controllers (Controller/):** loginValidation.php, logout.php, submit_feedback.php, submit_message.php
6. **Assets (ssets/):** style.css, alidation.js

### বিশেষ নোট (Login & Logout Validation)
- সেশন সুরক্ষা (KenaKataBDSession), CSRF টোকেন ভ্যালিডেশন (checkCsrf()), loginValidation.php ও logout.php তোমার অংশেই রাখা হয়েছে।
- GitHub-এ main branch-এ **তুমি সবার আগে** Pull Request merge করবে, যাতে বাকি টিমমেটরা main থেকে core ফাইলগুলো পায়।

