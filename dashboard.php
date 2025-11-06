<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raka Restaurant - Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.dataTables.css">

    
</head>

<body>
    <style>
        :root {
            --sidebar-bg: #2c3e50;
            --sidebar-text: #ecf0f1;
            --sidebar-hover-bg: #34495e;
            --sidebar-active-bg: #e74c3c;
            --main-bg: #f4f7fa;
            --card-bg: #ffffff;
            --text-primary: #333333;
            --shadow-color: rgba(0, 0, 0, 0.08);
            --sidebar-width: 250px;
            --edit-btn-bg: #2980b9;
            --delete-btn-bg: #c0392b;
            --add-btn-bg: #27ae60;
            /* Green for Add button */
        }

        /* Basic Reset and Body Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--main-bg);
            color: var(--text-primary);
        }

        /* Main Layout */
        .dashboard-layout {
            display: flex;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            padding-top: 20px;
        }

        .sidebar-header {
            text-align: center;
            padding: 15px;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--sidebar-hover-bg);
        }

        .sidebar-nav {
            list-style-type: none;
        }

        .sidebar-nav li a {
            display: flex;
            align-items: center;
            padding: 18px 30px;
            text-decoration: none;
            color: var(--sidebar-text);
            font-size: 1rem;
            font-weight: 500;
            transition: background-color 0.3s ease, padding-left 0.3s ease;
        }

        .sidebar-nav li a .fa-solid {
            width: 20px;
            margin-right: 15px;
            font-size: 1.1rem;
        }

        .sidebar-nav li a:hover {
            background-color: var(--sidebar-hover-bg);
            padding-left: 35px;
        }

        .sidebar-nav li a.active {
            background-color: var(--sidebar-active-bg);
            font-weight: 600;
        }

        /* Main Content Styles */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 30px;
        }

        .content-section {
            background-color: var(--card-bg);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px var(--shadow-color);
            min-height: 300px;
            display: none;
        }

        .content-section.active {
            display: block;
        }

        .content-section h1 {
            font-size: 2rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        /* Section Header with Add Button */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h1 {
            margin: 0;
            border: none;
            padding: 0;
            font-size: 2rem;
        }

        .btn-add {
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--add-btn-bg);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .btn-add:hover {
            background-color: #229954;
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100% !important;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
            vertical-align: middle;
        }

        table th {
            background-color: #f8f9fa;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }

        table td[colspan='6'] {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #777;
        }

        .table-image {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }

        /* Button Styles */
        .action-buttons a {
            display: inline-block;
            padding: 6px 12px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-right: 5px;
            transition: opacity 0.3s ease;
        }

        .action-buttons a:hover {
            opacity: 0.8;
        }

        .btn-edit {
            background-color: var(--edit-btn-bg);
        }

        .btn-delete {
            background-color: var(--delete-btn-bg);
        }
    </style>








    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-header">Raka Restaurant</div>
            <ul class="sidebar-nav">
                <li><a href="#contact" class="nav-link active" data-target="contact-section"><i class="fa-solid fa-address-book"></i><span>Contact Details</span></a></li>
                <li><a href="#menu" class="nav-link" data-target="menu-section"><i class="fa-solid fa-utensils"></i><span>Menu</span></a></li>
                <li><a href="#ambience" class="nav-link" data-target="ambience-section"><i class="fa-solid fa-image"></i><span>Ambiences</span></a></li>
            </ul>
        </aside>

        <main class="main-content">
            <section id="contact-section" class="content-section active">
                <h1>Contact Form Submissions</h1>
                <div class="table-container">
                    <table id="contactTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone Number</th>
                                <th>Message</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM `contactdetails` ORDER BY id ASC";
                            $result = mysqli_query($con, $sql);
                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $id = $row['id'];
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['phonenumber']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['message']) . "</td>";
                                    echo "<td class='action-buttons'>";
                                    echo "<a href='edit_contact.php?id=$id' class='btn-edit'>Edit</a>";
                                    echo "<a href='delete_contact.php?id=$id' class='btn-delete' onclick=\"return confirm('Are you sure you want to delete this message?');\">Delete</a>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="menu-section" class="content-section">
                <div class="section-header">
                    <h1>Menu Management</h1>
                    <a href="add_menu.php" class="btn-add">Add New Dish</a>
                </div>
                <div class="table-container">
                    <table id="menuTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Item Name</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $menu_sql = "SELECT * FROM `menudetails` ORDER BY id ASC";
                            $menu_result = mysqli_query($con, $menu_sql);
                            if ($menu_result && mysqli_num_rows($menu_result) > 0) {
                                while ($row = mysqli_fetch_assoc($menu_result)) {
                                    $id = $row['id'];
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($id) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['itemname']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                                    echo "<td>₹" . htmlspecialchars($row['amount']) . "</td>";
                                    echo "<td class='action-buttons'>";
                                    echo "<a href='edit_menu.php?id=$id' class='btn-edit'>Edit</a>";
                                    echo "<a href='delete_menu.php?id=$id' class='btn-delete' onclick=\"return confirm('Are you sure you want to delete this item?');\">Delete</a>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="ambience-section" class="content-section">
                <div class="section-header">
                    <h1>Ambience Management</h1>
                    <a href="add_ambience.php" class="btn-add">Add New Ambience</a>
                </div>
                <div class="table-container">
                    <table id="ambienceTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ambience_sql = "SELECT * FROM `ambiencedetails` ORDER BY id ASC";
                            $ambience_result = mysqli_query($con, $ambience_sql);
                            if ($ambience_result && mysqli_num_rows($ambience_result) > 0) {
                                while ($row = mysqli_fetch_assoc($ambience_result)) {
                                    echo "<tr><td>" . htmlspecialchars($row['id']) . "</td><td><img src='" . htmlspecialchars($row['image_path']) . "' class='table-image'></td><td>" . htmlspecialchars($row['name']) . "</td><td>" . htmlspecialchars($row['description']) . "</td><td class='action-buttons'><a href='edit_ambience.php?id={$row['id']}' class='btn-edit'>Edit</a><a href='delete_ambience.php?id={$row['id']}' class='btn-delete' onclick=\"return confirm('Are you sure?');\">Delete</a></td></tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ✅ 4. INITIALIZE DATATABLES ON ALL THREE TABLES
            $('#contactTable').DataTable();
            $('#menuTable').DataTable();
            $('#ambienceTable').DataTable();

            // Your existing JavaScript for sidebar navigation
            const navLinks = document.querySelectorAll('.nav-link');
            const contentSections = document.querySelectorAll('.content-section');

            function setActiveSection(targetId) {
                contentSections.forEach(section => {
                    section.classList.toggle('active', section.id === targetId);
                });
                navLinks.forEach(nav => {
                    nav.classList.toggle('active', nav.getAttribute('data-target') === targetId);
                });
            }

            navLinks.forEach(link => {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    const targetId = this.getAttribute('data-target');
                    setActiveSection(targetId);
                    window.location.hash = this.getAttribute('href');
                });
            });

            const currentHash = window.location.hash;
            if (currentHash === '#menu') {
                setActiveSection('menu-section');
            } else if (currentHash === '#ambience') {
                setActiveSection('ambience-section');
            } else {
                setActiveSection('contact-section');
            }
        });
    </script>
</body>

</html>