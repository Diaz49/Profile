<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <img src="https://via.placeholder.com/80" alt="User Avatar" class="profile-avatar-sidebar">
                <h3>Jane Doe</h3>
                <p>Web Developer</p>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="#" class="active"><i class="material-icons">dashboard</i> Dashboard</a></li>
                    <li><a href="#"><i class="material-icons">person</i> Profile</a></li>
                    <li><a href="#"><i class="material-icons">settings</i> Settings</a></li>
                    <li><a href="#"><i class="material-icons">message</i> Messages</a></li>
                    <li><a href="#"><i class="material-icons">notifications</i> Notifications</a></li>
                    <li><a href="#"><i class="material-icons">exit_to_app</i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="navbar">
                <button class="menu-toggle" id="menuToggle">
                    <i class="material-icons">menu</i>
                </button>
                <h2>Dashboard Overview</h2>
                <div class="user-info">
                    <span class="username">Jane Doe</span>
                    <img src="https://via.placeholder.com/40" alt="User Avatar" class="profile-avatar-navbar">
                </div>
            </header>

            <section class="profile-section">
                <div class="profile-card">
                    <div class="profile-header-card">
                        <img src="https://via.placeholder.com/120" alt="User Avatar" class="profile-avatar-large">
                        <div>
                            <h1>Jane Doe</h1>
                            <p>Web Developer | Email: jane.doe@example.com</p>
                            <p>Location: New York, USA</p>
                        </div>
                    </div>
                    <div class="profile-details">
                        <h3>About Me</h3>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                        </p>
                        <div class="stats-grid">
                            <div class="stat-item">
                                <h4>Projects Completed</h4>
                                <p>25</p>
                            </div>
                            <div class="stat-item">
                                <h4>Clients Served</h4>
                                <p>10</p>
                            </div>
                            <div class="stat-item">
                                <h4>Years Experience</h4>
                                <p>5</p>
                            </div>
                        </div>
                        <button class="edit-profile-btn">Edit Profile</button>
                    </div>
                </div>

                <div class="recent-activity-card card">
                    <h3>Recent Activity</h3>
                    <ul>
                        <li><span class="activity-time">2 hours ago:</span> Updated project "E-commerce Redesign"</li>
                        <li><span class="activity-time">Yesterday:</span> Replied to client inquiry</li>
                        <li><span class="activity-time">3 days ago:</span> Completed "Mobile App Concept"</li>
                        <li><span class="activity-time">1 week ago:</span> Attended "Frontend Summit 2024"</li>
                    </ul>
                </div>

                <div class="skills-card card">
                    <h3>Skills</h3>
                    <div class="skill-tags">
                        <span>HTML</span>
                        <span>CSS</span>
                        <span>JavaScript</span>
                        <span>React</span>
                        <span>Node.js</span>
                        <span>PHP</span>
                        <span>SQL</span>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="script.js"></script>
</body>
</html>