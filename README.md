<div align="center">

<img src="reviews/logo.png" alt="Skilled.U Logo" width="140">

# Skilled.U

### AI & Coding Institute Website, Ujjain

Industry-focused courses, internships and verified certificates, all in one place.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-UI-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

[Website](https://skilledu.in) • [Features](#-features) • [Quick Start](#-quick-start) • [Contributing](#-contributing)

</div>

---

## 📑 Table of Contents

- [About](#-about)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Certificate Flow](#-certificate-flow)
- [Project Structure](#-project-structure)
- [Quick Start](#-quick-start)
- [Deployment](#-deployment)
- [Contributing](#-contributing)

## 📖 About

**Skilled.U (Skilled.U)** is a tech academy offering hands-on programs in frontend, backend, full stack and AI engineering. This repository holds its website, including course pages and PHP features for certificates, enquiries and reviews.

## ✨ Features

| Feature | Description |
|---------|-------------|
| 🎓 **Courses** | Frontend, backend, full stack, mobile app, Python/ML and AI |
| 📜 **Certificates** | Admin login, PDF upload and search by certificate ID |
| 📬 **Contact Form** | Email delivery through EmailJS |
| ⭐ **Review Generator** | AI-assisted review drafts for students |
| 💼 **Internships** | Career and internship pages |
| 💬 **Testimonials** | Student feedback and blog sections |

## 🛠 Tech Stack

| Layer | Technology |
|-------|------------|
| **Frontend** | HTML5, CSS3, JavaScript, Bootstrap, jQuery, Swiper, AOS |
| **Backend** | PHP |
| **Database** | MySQL / MariaDB |
| **Services** | EmailJS, LLM API |
| **Server** | Apache or PHP built-in server |

## 🔄 Certificate Flow

```mermaid
flowchart LR
    A[Admin Login] --> B[Certificate Form]
    B --> C[Upload PDF]
    C --> D[(MySQL Database)]
    E[Certificate ID Search] --> D
    D --> F[Verification Result]
```

## 📂 Project Structure

```text
skilledu/
├── index.html                        # Homepage
├── all-courses.html                  # Course listing
├── contact.html                      # Contact page
├── assets/                           # CSS, JS, fonts and images
├── blog/                             # Blog pages
├── enq/                              # Enquiry pages
├── reviews/                          # AI review generator
├── Skilledu_career_internship/       # Career and internship pages
├── SkilledU_Testimonials_Standalone/ # Testimonials module
├── database/                         # Certifications table SQL
├── uploads/                          # Certificate PDFs
├── audit/                            # SEO, UI/UX and performance reports
├── login.php                         # Admin login
├── certificate-form.php              # Certificate form
├── submit_certification.php          # Upload handler
├── search_certificate.php            # Certificate search
├── certificate-detail.php            # Certificate details
├── send-contact.php                  # Contact form handler
└── skilledu_dummy.sql                # Development database
```

## 🚀 Quick Start

### Prerequisites

- PHP 8.x with `mysqli`, `pdo_mysql` and `curl`
- MySQL or MariaDB
- Git

### Installation

**1. Clone the repository**

```bash
git clone -b dev https://github.com/skilledu/skilledu.git
cd skilledu
```

**2. Import the database**

```bash
mysql -u root -p < skilledu_dummy.sql
```

**3. Configure the environment**

Create or update `.env` in the project root:

```env
EMAILJS_SERVICE_ID=your_service_id
EMAILJS_TEMPLATE_ID=your_template_id
EMAILJS_PUBLIC_KEY=your_public_key
EMAILJS_PRIVATE_KEY=your_private_key
```

> Database credentials are set inside the PHP files. The review generator is configured in `reviews/config.php`.

**4. Run the server**

```bash
php -S localhost:8080
```

Open <http://localhost:8080> in your browser.

📘 For test logins and detailed steps, see the [Setup Guide](SETUP_AND_AGENT_GUIDE.md).

## 🌐 Deployment

- [ ] Set production database credentials
- [ ] Add production API keys without committing them
- [ ] Enable HTTPS and the redirect rules in `.htaccess`
- [ ] Verify certificate upload and search

## 🤝 Contributing

1. Create a branch from `dev`: `git checkout -b feature/your-feature`
2. Commit your changes: `git commit -m "Add: your feature"`
3. Push it: `git push origin feature/your-feature`
4. Open a Pull Request against `dev`

---

<div align="center">

**Made with ❤️ by the Skilled.U Team, Ujjain**

⭐ Star this repository if you find it helpful!

</div>
