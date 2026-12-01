# 🕵️ Cipher Intelligence

### Think. Investigate. Analyse. Solve.

**Cipher Intelligence** is an interactive investigation and mystery-solving platform designed to develop critical thinking, logical reasoning, observation, and analytical skills. It provides users with an engaging environment where they can step into the role of an investigator, examine evidence, analyse suspects, uncover hidden clues, and solve challenging cases.

The platform combines fictional detective investigations, interactive practice challenges, and educational real-world crime studies into one unified experience.

## 🌐 About the Project

Cipher Intelligence transforms traditional mystery-solving into an interactive digital experience. Instead of simply reading a mystery, users actively participate in investigations by studying case details, examining clues, evaluating suspect statements, using hints, and submitting their deductions.

The platform is designed for anyone interested in detective stories, criminal investigations, puzzles, and analytical problem-solving.

## ✨ Key Features

### 🔍 Interactive Case Files
- Explore investigation-based stories and mystery scenarios.
- Examine evidence, clues, and suspect statements.
- Analyse information to reach logical conclusions.

### 🧩 Practice Cases
- Explore a collection of 10 fictional investigation cases.
- Choose from different difficulty levels.
- Search and filter cases based on available categories.
- Read detailed case descriptions and examine clues.
- Use hints to assist with challenging investigations.
- Submit answers and receive immediate feedback.

### 📚 Real-World Investigations
- Explore educational summaries of notable real-world criminal investigations.
- Learn about investigative methods, evidence analysis, and problem-solving.
- Access external references for further reading.

### 👤 User Authentication and Profiles
- Create a personal investigator account.
- Securely register and log in.
- View profile information and investigation progress.
- Track attempted cases and performance.

### 📊 Progress Tracking
- Save case attempts and scores.
- Monitor investigation performance.
- View previously attempted cases through the user profile.

### 💬 Feedback System
- Submit feedback and suggestions through the website.
- Store visitor feedback in the database.

### 🛡️ Admin Dashboard
- Dedicated administrator login.
- Separate administrator authentication.
- Protected feedback management dashboard.
- Secure password storage and session-based access control.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Interactive features and dynamic content |
| PHP | Backend processing and authentication |
| MySQL | Database management |
| PDO | Secure database connectivity |

## 🗄️ Database Structure

The application uses MySQL with four primary tables:

- **users** – Stores registered investigator accounts.
- **case_progress** – Stores attempted cases and scores.
- **feedback** – Stores feedback submitted by visitors.
- **admins** – Stores administrator account details.

## 🚀 Getting Started

To run Cipher Intelligence locally:

1. Install [XAMPP](https://www.apachefriends.org/).
2. Start Apache and MySQL.
3. Place the project folder inside the XAMPP `htdocs` directory.
4. Open phpMyAdmin.
5. Create the project database and import `database.sql`.
6. Configure the database credentials in `config.php`.
7. Open the website in your browser:

   `http://localhost/Cipher_Intelligence/`

### Admin Account Setup

1. Open:

   `http://localhost/Cipher_Intelligence/admin-setup.php`

2. Create the first administrator account.
3. Access the admin dashboard after successful setup.
4. For subsequent access, use:

   `http://localhost/Cipher_Intelligence/admin-login.php`

5. Disable or remove the initial setup page after creating the administrator account.

## 🎯 Project Objective

The primary objective of Cipher Intelligence is to make investigation-based learning more engaging and interactive. By combining storytelling with evidence evaluation and logical deduction, the platform encourages users to think critically, question assumptions, and approach problems from multiple perspectives.

## 🔮 Future Enhancements

- More investigation scenarios and case collections.
- Advanced difficulty levels and timed challenges.
- Improved performance analytics and investigator rankings.
- Expanded administrator controls.
- Enhanced mobile responsiveness.
- Additional interactive investigative tools.

## 👨‍💻 Project

**Cipher Intelligence** — An interactive web-based investigation and case-solving platform.

Built with HTML, CSS, JavaScript, PHP, and MySQL.

---

*Every clue matters. Every detail counts. Every case has a story.*
