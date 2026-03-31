# Premium PHP CMS 🚀

Ek lightweight, secure, aur aesthetically premium Custom Content Management System (CMS) jise purely PHP, PDO, aur Vanilla CSS ke sath banaya gaya hai.

## 🌟 Key Features
- **SaaS-like Premium UI:** Custom CSS system with clean typography (Inter font), flexible grids, aur professional light theme.
- **Secure Authentication:** Password hashing (`password_hash`) aur proper session management ke zariye secured login.
- **CRUD Operations:** Dashboard se Posts aur Categories banana (Create), parhna (Read), modify (Update), aur delete karna.
- **Dynamic Search:** Homepage par fast article search feature.
- **Image Uploads:** Secure image handling for article wrappers.

## 🛠️ Tech Stack
- **Backend:** PHP 8+ (PDO for secure database interaction)
- **Frontend:** Vanilla CSS3, HTML5
- **Database:** MySQL

## ⚙️ Installation & Setup

1. **Repository Clone karein**
   ```bash
   git clone https://github.com/yourusername/your-repo-name.git
   cd your-repo-name
   ```

2. **Database Import karein**
   - PhpMyAdmin terminal open karein aur `cms_db` ke naam se ek naya database banayin.
   - Project folder mein mojood `database.sql` file ko import karein taake tables (categories, posts, users) theek se ban jayen.

3. **Database Configure karein**
   - `config/` folder mein jayen.
   - `db.example.php` ko copy kar ke `db.php` naam rakh dein.
   - Apne credentials (username, password) ko `db.php` mein update karein.

4. **Run the Project**
   - Agar aap XAMPP/WAMP use kar rahe hain, to project ko `htdocs` ya `www` mein rakhein aur browser mein check karein.
   - Ya phir CLI me local PHP server start karke check karein:
     ```bash
     php -S localhost:8000
     ```

## 🔒 Usage Tips
(Admin features use karne ke liye `register.php` pe naye user se sign up karein).
Dhyan rahe ke live system pe hamesha proper `.env` approach aur hidden DB structures follow hon.

---
**Made with ❤️ in PHP**
