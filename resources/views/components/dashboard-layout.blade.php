<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Art Gallery Dashboard</title>
    <style>
        /* Base Notion/SaaS Styling */
        :root {
            --bg-color: #f7f8fa;
            /* Light background */
            --surface-color: #ffffff;
            /* Card/Surface background */
            --text-color: #1e1e1e;
            --subtle-text: #6b7280;
            --primary-color: #007aff;
            /* A professional, cool blue */
            --border-color: #e5e7eb;
            /* Light border/separator */
            --shadow-light: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px 0 rgba(0, 0, 0, 0.02);
            --shadow-medium: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        /* --- Dashboard Layout --- */

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar --- */

        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--surface-color);
            border-right: 1px solid var(--border-color);
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-light);
            /* Subtle elevation */
            position: fixed;
            height: 100%;
        }

        .logo {
            font-size: 1.4rem;
            font-weight: 700;
            padding: 0 20px 30px;
            color: var(--primary-color);
        }

        .nav-menu {
            flex-grow: 1;
        }

        .nav-menu ul {
            list-style: none;
        }

        .nav-menu li a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            text-decoration: none;
            color: var(--subtle-text);
            font-weight: 500;
            transition: background-color 0.2s, color 0.2s;
            border-left: 3px solid transparent;
        }

        .nav-menu li a i {
            margin-right: 12px;
            width: 20px;
        }

        .nav-menu li a:hover {
            color: var(--text-color);
            background-color: #f3f4f6;
        }

        .nav-menu li.active a {
            color: var(--primary-color);
            background-color: #e0edff;
            /* Light primary background */
            border-left-color: var(--primary-color);
        }

        .settings-link {
            padding: 20px;
            border-top: 1px solid var(--border-color);
        }

        .settings-link a {
            display: block;
            text-decoration: none;
            color: var(--subtle-text);
            font-weight: 500;
        }

        .settings-link a i {
            margin-right: 12px;
        }

        .settings-link a:hover {
            color: var(--text-color);
        }

        /* --- Main Content --- */

        .main-content {
            flex-grow: 1;
            margin-left: var(--sidebar-width);
            /* Offset for fixed sidebar */
            padding: 30px;
        }

        /* Header */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .dashboard-header h1 {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .search-profile {
            display: flex;
            align-items: center;
        }

        .search-profile input[type="text"] {
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-family: inherit;
            width: 250px;
            margin-right: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .search-profile input[type="text"]:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 1px var(--primary-color);
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            background-color: #fcd34d;
            /* Yellow/Gold for Curator */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #92400e;
            font-size: 1.1rem;
            cursor: pointer;
        }

        /* --- Cards and Grids (The Notion/SaaS Aesthetic) --- */

        /* Shared Card Style */
        .metric-card,
        .section-card {
            background-color: var(--surface-color);
            border-radius: 8px;
            padding: 20px;
            box-shadow: var(--shadow-medium);
            border: 1px solid var(--border-color);
        }

        /* Key Metrics Grid */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .metric-card {
            text-align: left;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s;
        }

        .metric-card:hover {
            transform: translateY(-2px);
        }

        .metric-icon {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .metric-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-color);
            line-height: 1;
            margin-bottom: 5px;
        }

        .metric-label {
            font-size: 0.9rem;
            color: var(--subtle-text);
        }

        /* Main Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            /* Two main columns */
            gap: 20px;
            grid-template-rows: auto auto;
        }

        .inventory-status {
            grid-column: 1 / 3;
            /* Inventory spans both columns */
        }

        .section-card h2 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .view-all-link {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 500;
            font-size: 0.95rem;
        }

        /* --- Notion List Style (Recent Inquiries) --- */

        .notion-list {
            list-style: none;
            border-top: 1px solid var(--border-color);
        }

        .notion-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.95rem;
        }

        .notion-list li:last-child {
            border-bottom: none;
        }

        .notion-list .status {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
            margin-right: 15px;
            min-width: 60px;
            text-align: center;
        }

        .status.new {
            background-color: #d1fae5;
            /* Light Green */
            color: #065f46;
        }

        .status.pending {
            background-color: #fef3c7;
            /* Light Yellow */
            color: #92400e;
        }

        .status.closed {
            background-color: #e0edff;
            /* Light Blue */
            color: var(--primary-color);
        }

        .notion-list .date {
            color: var(--subtle-text);
            font-size: 0.85rem;
        }

        /* --- Events Card --- */
        .event-item {
            display: flex;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed var(--border-color);
        }

        .event-item:last-of-type {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .event-date {
            background-color: var(--bg-color);
            padding: 8px 12px;
            border-radius: 6px;
            text-align: center;
            margin-right: 15px;
            font-size: 1rem;
            line-height: 1.2;
            font-weight: 600;
            color: var(--primary-color);
            min-width: 65px;
            border: 1px solid var(--border-color);
        }

        .event-details p {
            font-size: 0.9rem;
            color: var(--subtle-text);
        }

        /* --- Inventory Status Bars --- */

        .status-bars>div {
            margin-bottom: 15px;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .status-bar .progress {
            height: 8px;
            background-color: var(--primary-color);
            border-radius: 4px;
            margin-top: 5px;
            transition: width 0.5s ease-in-out;
        }

        .status-bar {
            background-color: var(--bg-color);
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
        }

        /* Custom colors for progress bars for variety */
        .painting-bar .progress {
            background-color: #ef4444;
        }

        /* Red */
        .sculpture-bar .progress {
            background-color: #f97316;
        }

        /* Orange */
        .photography-bar .progress {
            background-color: #10b981;
        }

        /* Emerald */
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <div class="dashboard-container">
        {{-- sidebar --}}
            <x-dashboard-sidebar />

        {{-- main content --}}
        <main class="main-content">
            <header class="dashboard-header">
                <h1>Welcome back, Curator</h1>
                <div class="search-profile">
                    <input type="text" placeholder="Search Artworks, Artists...">
                    <div class="profile-avatar">C</div>
                </div>
            </header>

            {{ $slot }}
        </main>
    </div>
</body>

</html>
