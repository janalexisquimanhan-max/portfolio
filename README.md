# 🌟 Team PURA WordPress Professional Portfolio

## 📌 Project Overview
The **Team PURA WordPress Professional Portfolio** is a custom team-developed website created as the final project for the **Cloud Computing** subject of the **Bachelor of Science in Information Technology (BSIT)** program.

The portfolio showcases the team's identity, members, technical skills, projects, and professional information through a customized, cyber-themed modern WordPress theme featuring a 3D welcome experience, floating island navigation, and dedicated individual portfolio pages.

---

## 🎯 Project Objectives
- Develop a professional, modern, and responsive team portfolio website.
- Showcase the technical skills, projects, and achievements of all four team members.
- Apply advanced WordPress theme development, template hierarchy, and custom routing techniques.
- Utilize Git and GitHub for version control, project progress monitoring, and collaborative workflow.
- Deploy the website using a cloud hosting platform.
- Deliver an engaging user experience with frosted glassmorphism, 3D interactive splash screens, and smooth micro-animations.

---

## 🛠️ Technologies Used

| Technology | Purpose |
| :--- | :--- |
| **WordPress** | Content management system and theme framework |
| **PHP (8.x)** | WordPress theme development, routing, and dynamic data handling |
| **HTML5** | Semantic website structure, layout, and accessible content |
| **CSS3** | Modern cyberpunk glassmorphism, responsive grid/flexbox, and keyframe animations |
| **JavaScript (ES6+)** | Interactive website functionality, floating navigation, 3D tilt, and scroll effects |
| **Git** | Version control and tracking project changes |
| **GitHub** | Repository hosting and team project collaboration |
| **Laragon** | Local WordPress and MySQL development environment |
| **Cloud Hosting** | Production website deployment and cloud infrastructure |

---

## 📂 Project Structure

```
portfolio/
├── .gitignore
├── README.md
├── functions.php
├── header.php
├── footer.php
├── front-page.php
├── index.php
├── member.php
├── welcome.php
├── style.css
└── images/
    ├── unchaka_team_poster.png
    ├── unchaka_team_poster_background_added.png
    ├── home.png
    ├── member P.png
    ├── member D.png
    ├── member F.jpg
    ├── member Q.png
    ├── pabulario.png
    ├── dayanan.png
    ├── fernandez.png
    ├── quimanhan.png
    ├── project-analytics-preview.svg
    ├── project-platform-preview.svg
    └── project-portfolio-preview.svg
```

---

## ⚙️ Theme Files and Functions

| File | Description |
| :--- | :--- |
| **`functions.php`** | Registers theme features, navigation menus, centralized member data registry, and custom URL query var routing. |
| **`front-page.php`** | Front page controller routing visitors seamlessly between the 3D Welcome splash page and the main portfolio. |
| **`index.php`** | Contains the main structure and sections of the portfolio (Hero with flanking clickable cards, About, Members, Skills, Projects, Contact). |
| **`header.php`** | Outputs head metadata, Google Fonts, cache-busting stylesheet links, and the floating top-center island navigation bar. |
| **`footer.php`** | Renders footer copyright, mobile menu toggle scripts, smooth anchor scroll observers, landing pulse animations, project dialogs, resume dialogs, and the theme-wide image lightbox. |
| **`member.php`** | Dedicated individual portfolio template displaying member profiles, theme badges, skill cards, and project highlights. |
| **`welcome.php`** | Standalone 3D interactive welcome splash page featuring an animated poster backdrop, floating badges, and perspective tilt cards. |
| **`style.css`** | Defines the visual design, typography, glowing cyberpunk palette, frosted glassmorphism, image lightbox, project dialogs, and responsive styling. |
| **`images/`** | Stores the team's official posters, profile photos, cutout avatars, and project illustration SVGs. |

---

## 💻 JavaScript & Interactive Functionality
The custom JavaScript scripts enhance the user experience through the following features:

- **Floating Top-Center Navigation**: Frosted-glass island navbar with neon purple ambient glow, smooth entrance drop animation, and pill-shaped hover states.
- **Flanking Clickable Hero Member Cards**: Four interactive portrait cards flanking the hero title with subtle floating animations that link directly to each member's portfolio.
- **3D Parallax & Perspective Tilt**: Interactive card physics on the 3D Welcome page responding to cursor movements with real-time lighting glare.
- **Mobile Navigation Drawer**: Responsive menu toggle button with smooth expand/collapse transitions for small screens.
- **Smooth Anchor Scroll & Section Landing Pulse**: Automatically offsets fixed navigation headers and triggers a luminous accent pulse when jumping back to specific sections (e.g. `#members`).
- **Scroll Reveal Animations**: Uses `IntersectionObserver` to gracefully animate elements into view as the user scrolls down the page.
- **Image Zoom / Lightbox**: Every portfolio image can be clicked or keyboard-focused and opened in a full-screen-style modal lightbox.
- **Lightbox Controls**: Zoomed images can be closed using the close button, the `Escape` key, or a click outside the image viewer.
- **Project Galleries**: Project preview cards open accessible modal dialogs containing the project's image gallery and sample descriptions.
- **Resume Viewer**: Member resume images open in an animated modal and can be closed using the close button, backdrop click, or `Escape` key.
- **Member Dancing GIF Toggle**: Dayanan, Pabulario, and Fernandez can click their profile photo or the button below it to switch between the normal photo and their individual dancing GIF.

---

## 🚀 Development Progress

- [x] Set up local WordPress development environment on Laragon.
- [x] Initialize Git repository and connect to GitHub.
- [x] Create custom WordPress theme structure (`portfolio`).
- [x] Implement theme settings, custom query vars, and template include hooks in `functions.php`.
- [x] Design floating top-center glassmorphism navigation pill.
- [x] Develop animated 3D Welcome page (`welcome.php`) with team poster backdrop.
- [x] Implement Hero section with 4 clickable flanking member cards (2 on the left, 2 on the right).
- [x] Create individual member portfolio profile template (`member.php`).
- [x] Assign designated member photography (`member P/D/F/Q` and `pabulario/dayanan/fernandez/quimanhan`).
- [x] Implement smooth anchor scroll compensation and target pulse animations.
- [x] Polish mobile and tablet responsiveness across all breakpoints.
- [x] Fix PHP 8 type safety for dynamic skill and project arrays.
- [x] Add project gallery dialogs and resume dialogs.
- [x] Add a theme-wide clickable image zoom/lightbox for portraits, posters, resumes, and project images.
- [x] Add keyboard and mouse controls for opening and closing the image lightbox.
- [x] Create comprehensive project documentation in `README.md`.
- [ ] Perform final production deployment and cloud hosting configuration.

---

## 👥 Team Members

| Member | Role | Specialization & Key Contributions |
| :--- | :--- | :--- |
| **Pabulario Sandrick Jan** | Project Manager (PM) | Team leadership, web/mobile development, project planning, and backend architecture (HTML, CSS, JS, PHP, Laravel). |
| **Dayanan Archie** | Technical Writer | Technical documentation, UI/UX research, specification papers, and content editing. |
| **Fernandez Nathaniel** | System Analyst | System blueprints, database schema design, system analysis, and frontend/backend integration (HTML, CSS, JS, React). |
| **Quimanhan Jan Alexis** | Programmer | Full-stack application programming, database design, WordPress theme implementation, and backend logic (PHP, Laravel, MySQL). |

---

## 🔗 Repository
**GitHub Repository:**  
👉 [https://github.com/janalexisquimanhan-max/portfolio](https://github.com/janalexisquimanhan-max/portfolio)

---

## 🎓 Academic Project
- **Program:** Bachelor of Science in Information Technology (BSIT)
- **Subject:** Cloud Computing
- **Project:** WordPress Professional Portfolio
- **Developed by:** **Team UNCHAKA**
