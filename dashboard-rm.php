<?php
header("X-Robots-Tag: noindex, nofollow", true);

// require_once 'config/session_init.php';
require_once 'config/session_check.php';
require_once 'config/config.php';
require_once 'includes/auth.php';
require_once 'classes/Employee.php';
require_once 'classes/Task.php';
// require_once 'classes/TaskCategory.php';

requireRole(['rm', 'admin']);

$emp_id = $_SESSION['emp_id'];

$empObj = new Employee($conn);
$taskObj = new Task($conn);
// $taskCategoryObj = new TaskCategory($conn);

$employee = $empObj->getEmployeeById($emp_id);
$teamEmployees = $empObj->getEmployeesByRMId($emp_id);
$teamEmployeeIds = array_column($teamEmployees, 'emp_id');
// print_r($teamEmployeeIds);die;
// $tasks = $taskObj->getEmployeeTasks($emp_id);
// $taskCategories = $taskCategoryObj->getCategoriesByDept($employee['dept_id']);
// print_r($taskCategories);die;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Home</title>
    <link rel="stylesheet" href="assets/css/index2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .description-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
        }

        .description-cell:hover {
            border: 2px solid yellow;
        }

        #desc-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        #desc-modal-content {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            position: relative;
        }

        #desc-modal-body {
            padding: 15px;
            min-width: 400px;
            max-width: 600px;
            max-height: 80vh;
            min-height: 200px;
            overflow-y: auto;
            font-size: .9rem;
        }

        #desc-modal-close {
            position: absolute;
            top: 10px;
            right: 12px;
            cursor: pointer;
            font-size: 25px;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <!-- Header Dblist-->
    <header>
        <a href="dashboard">
            <div class="logo">
                <img src="assets/images/wnet-image.png" alt="WildNet logo">
            </div>
        </a>
        <div class="search-area">
            <h3 class="head">Hi <?= explode(' ', $employee['name'])[0] ?></h3> <!-- Show First Name -->
            <div class="actions">
                <!-- <label id="profile-label">
                    <i class="fa-solid fa-user"></i>
                    <button id="profile-toggle">
                        <i class="fa-solid fa-caret-down"></i>
                    </button>
                    <div id="profile-dropdown" class="profile-dropdown">
                        <a href="manage-profile" class="dropdown-item">My Profile</a>
                        <hr>
                        <a href="manage-profile" class="dropdown-item">Reset Password</a>
                    </div>
                </label>
                <a href="#" id="logout-link">
                    <i class="fa-solid fa-power-off"></i>
                    <span>Logout</span>
                </a> -->
            </div>
        </div>
    </header>
    <?php
    include_once 'includes/sidebar-rm.php';
    ?>
    <main>
        <div class="top-row">
            <!-- <h3 class="">Home</h3> -->
            <div class="left">
                <!-- Filter Boxes -->
                <!-- <div class="filters"> -->
                <div class="filter-multiselect">
                    <div class="select-box">Timeline<i class="fa-solid fa-caret-down"></i></div>
                    <div class="options">
                        <!-- <label><input type="checkbox" class="select-all timeline-filter" value="">Select All</label> -->
                        <!-- <label><input type="checkbox" class="filter-option timeline-filter" value="today"> Today</label> -->
                        <label><input type="checkbox" class="filter-option timeline-filter" value="last7"> Last 7
                            Days</label>
                        <label><input type="checkbox" class="filter-option timeline-filter" value="last30"> Last 30
                            Days</label>
                        <!-- <label><input type="checkbox" class="filter-option timeline-filter" value="lastyear"> Last
                        Year</label> -->
                        <label id="custom-range-label">
                            <input type="checkbox" class="timeline-filter custom-range-checkbox" value="custom"> Custom
                            <div class="custom-date-range" style="display: none;">
                                From -
                                <input type="date" class="custom-from-date" placeholder="From">
                                To -
                                <input type="date" class="custom-to-date" placeholder="To">
                            </div>
                        </label>
                    </div>
                </div>
                <div class="filter-multiselect">
                    <div class="select-box">Employee Name <i class="fa-solid fa-caret-down"></i></div>
                    <div class="options">
                        <label><input type="text" class="employee-filter-input" name="emp-name"
                                placeholder="Search employee..."></label>
                        <label><input type="checkbox" class="employee-filter select-all" value=""> Select All</label>

                        <?php foreach ($teamEmployees as $teamEmployee) { ?>
                            <label class="employee-option">
                                <input type="checkbox" class="filter-option employee-filter"
                                    value="<?= $teamEmployee['emp_id'] ?>">
                                <?= $teamEmployee['name'] ?>
                            </label>
                        <?php } ?>
                    </div>
                </div>
                <div class="filter-multiselect">
                    <div class="select-box">Task Status <i class="fa-solid fa-caret-down"></i></div>
                    <div class="options">
                        <label><input type="checkbox" class="status-filter select-all" value=""> Select All</label>
                        <label><input type="checkbox" class="filter-option status-filter" value="0"> Approval Pending
                        </label>
                        <label><input type="checkbox" class="filter-option status-filter" value="1"> Approved
                        </label>
                        <label><input type="checkbox" class="filter-option status-filter" value="-1"> Unapproved
                        </label>
                    </div>
                </div>

                <!-- </div> -->
            </div>
            <div class="right">
                <button class="action-btn" id="bulk-approve-btn">Approve All</button>
                <button class="action-btn" id="clear-filter-btn">Clear Filters</button>
            </div>
        </div>
        <div class="content-area">
            <div class="tasklist grid-item">
                <div class="task-table-wrapper">
                    <table id="tasktable">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select-all"></th>
                                <th>Date</th>
                                <th>Emp Id</th>
                                <th>Name</th>
                                <th>Working/Leave</th>
                                <th>Nature of Task</th>
                                <th>Task Brief</th>
                                <th>Description</th>
                                <th>Client</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th>Comments</th>
                            </tr>
                        </thead>
                        <tbody id="tasktablebody">
                            <!-- Employees Tasks to be fetched via Ajax -->
                        </tbody>
                    </table>
                </div>
                <div class="pagination" id="taskPagination">
                    <button class="first">First</button>
                    <button class="prev">Prev</button>
                    <span class="pages"><button class="page-btn active">1</button></span>
                    <button class="next">Next</button>
                    <button class="last">Last</button>
                </div>
            </div>
            <div class="graph graph1 grid-item">
                <h5>Weekly Work Hours</h5>
                <!-- Area Chart -->
                <canvas id="hoursChart"></canvas>
            </div>
            <div class="graph graph2 grid-item">
                <h5>Leaves</h5>
                <!-- Line Chart -->
                <canvas id="leavesChart"></canvas>
            </div>
            <div class="graph graph3 grid-item">
                <h5>Working Days</h5>
                <!-- Pie Chart -->
                <canvas id="workdaysChart"></canvas>
            </div>
        </div>
    </main>
    <!-- <footer></footer> -->

    <!-- Message Toast -->
    <div id="toast">Saved Successfully!</div>

    <!-- Custom Alert -->
    <div id="custom-alert" class="alert-overlay">
        <div class="alert-box" id="alert-box">
            <p id="alert-message">Alert Message</p>
            <div class="alert-actions">
                <button id="alert-confirm-btn">Yes</button>
                <button id="alert-cancel-btn">No</button>
            </div>
        </div>
    </div>


    <!-- Task Description Modal -->
    <div id="desc-modal" style="display: none;">
        <div id="desc-modal-content">
            <div id="desc-modal-header">
                <h4 style="font-weight: 500">Task Description</h4>
                <span id="desc-modal-close">&times;</span>
            </div>
            <hr>
            <div id="desc-modal-body"></div>
        </div>
    </div>
    <script>
        // Show modal with full description
        document.addEventListener('click', function (e) {
            const target = e.target;
            if (target.classList.contains('description-cell')) {
                const fullText = target.dataset.full;
                if (fullText && fullText !== '-') {
                    document.getElementById('desc-modal-body').textContent = fullText;
                    document.getElementById('desc-modal').style.display = 'flex';
                }
            }
        });

        // Close modal
        document.getElementById('desc-modal-close').addEventListener('click', function () {
            document.getElementById('desc-modal').style.display = 'none';
        });

        // Optional: Close on overlay click
        document.getElementById('desc-modal').addEventListener('click', function (e) {
            if (e.target.id === 'desc-modal') {
                e.currentTarget.style.display = 'none';
            }
        });

    </script>


    <?php
    // Add task entry modal
    // include_once 'task-modal.php';
    // Edit Profile Photo Modal 
    include_once 'photo-modal.php';
    ?>

    <script>
        function showToast(message, isError = false) {
            const toast = document.getElementById('toast');
            toast.textContent = message;

            if (isError) {
                toast.style.backgroundColor = '#ef828c';
            } else {
                toast.style.backgroundColor = '#5eda7b';
            }

            toast.className = 'show';

            setTimeout(() => { toast.classList.remove('show') }, 3000);
        }

    </script>

    <!-- Task Modal Script -->
    <!-- <script>
        const addModal = document.getElementById('modal-dialog-common');
        // const addButton = document.getElementById('add-btn');
        const openButton = document.getElementById('open-modal-btn');
        const closeButton = document.getElementById('close-btn');

        openButton.addEventListener('click', function (e) {
            addModal.classList.add('show');
        });

        // Close modal
        closeButton.addEventListener('click', () => {
            addModal.classList.remove('show');
        });

        window.addEventListener('click', (e) => {
            if (addModal === e.target) addModal.classList.remove('show');
        })
    </script> -->

    <!-- Graphs Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="assets/js/graph.js"></script>

    <script src="assets/js/filters.js"></script>

    <script>
        const loggedUserId = <?= $emp_id ?>;
        const allowedEmployees = <?= json_encode(value: $deptEmployeeIds ?? $teamEmployeeIds ?? []) ?>;
        console.log(allowedEmployees);

    </script>
    <script>

        let currentPage = 1;
        let limit = 25; // default rows per page

        document.addEventListener('DOMContentLoaded', function () {
            const filterInputs = document.querySelectorAll('.filter-option, .timeline-filter, .employee-filter, .status-filter, .custom-from-date, .custom-to-date');
            const taskTableContainer = document.querySelector('.task-table-wrapper');

            filterInputs.forEach(input => {
                input.addEventListener('change', applyFilters);
            });

            // Exposing applyFilters() to window scope to call globally
            window.applyFilters = applyFilters;

            function applyFilters() {
                // Get selected employee names
                const selectedEmployees = Array.from(document.querySelectorAll('.filter-option.employee-filter:checked')).map(el => el.value);
                // Get selected departments
                const selectedManagers = [loggedUserId];
                const selectedDepartments = Array.from(document.querySelectorAll('.department-filter:checked')).map(el => el.value);
                // Get selected Approval Status
                const selectedStatus = Array.from(document.querySelectorAll('.status-filter:checked')).map(el => el.value);
                // Timeline Logic
                const customCheckbox = document.querySelector('.custom-range-checkbox');
                let timeline = '';
                let customFrom = '';
                let customTo = '';

                if (customCheckbox.checked) {
                    customFrom = document.querySelector('.custom-from-date').value;
                    customTo = document.querySelector('.custom-to-date').value;
                    timeline = 'custom'; // Mark it as custom in the request
                } else {
                    const selectedTimelines = Array.from(document.querySelectorAll('.timeline-filter:checked')).map(el => el.value);
                    if (selectedTimelines.length > 0) {
                        timeline = selectedTimelines[0]; // Only one allowed at a time
                    }
                }

                fetch('api/filter-tasks', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        loggedUserId: loggedUserId,
                        employees: selectedEmployees,
                        allowedEmployees: allowedEmployees,
                        departments: selectedDepartments,
                        managers: selectedManagers,
                        status: selectedStatus,
                        timeline: timeline,
                        customFrom: customFrom,
                        customTo: customTo,
                        page: currentPage,
                        limit: limit
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        updateTaskTable(data.tasks);
                        renderPagination(data.total, data.page, data.limit);
                        taskTableContainer.scrollTo({ top: 0});                        


                        if (selectedEmployees.length === 1) {
                            // console.log(selectedEmployees[0]);
                            loadGraphs([selectedEmployees[0]]); // Pass emp_id
                            document.querySelectorAll('.graph').forEach(graph => graph.style.display = 'flex');
                            document.querySelector('.content-area').style.display = 'grid';
                        } else {
                            document.querySelectorAll('.graph').forEach(graph => graph.style.display = 'none');
                            document.querySelector('.content-area').style.display = 'flex';
                            if (hoursChart) hoursChart.destroy();
                            if (leavesChart) leavesChart.destroy();
                            if (workdaysChart) workdaysChart.destroy();

                        }

                    })
                    .catch(error => console.error('Error:', error));
            }

            function updateTaskTable(tasks) {
                const tableBody = document.querySelector('#tasktablebody');
                tableBody.innerHTML = '';

                tasks.forEach(task => {
                    let row = `
                <tr data-task-id="${task.task_id}">
                    <td><input type="checkbox" class="select-task"></td>
                    <td>${formatDate(task.date)}</td>
                    <td>${task.emp_id}</td>
                    <td>${task.name}</td>
                    <td>${task.worktype}</td>
                    <td>${task.cat_name}</td>
                    <td>${task.brief || '-'}</td>
                    <td class="description-cell" data-full="${task.description || '-'}">
                    ${task.description?.substring(0, 50) || ''}${task.description?.length > 50 ? '...' : ''}
                    </td>
                    <td>${task.client_name || '-'}</td>
                    <td>${formatTime(task.duration)}</td>
                    <td>
                        <select name="status-dropdown" class="status-dropdown ${task.status == '0' ? 'pending' : task.status == 1 ? 'approved' : 'unapproved'}">
                            <option value="0" ${task.status == 0 ? 'selected' : ''} disabled hidden>Pending</option>
                            <option value="1" ${task.status == 1 ? 'selected' : ''}>Approved</option>
                            <option value="-1" ${task.status == -1 ? 'selected' : ''}>Unapproved</option>
                        </select>
                    </td>
                    <td><input type="text" name="comment" value="${task.comment ?? ''}" placeholder="Add Comment" readonly></td>
                </tr>
            `;
                    tableBody.innerHTML += row;
                });
            }


            function renderPagination(total, page, limit) {
                const totalPages = Math.ceil(total / limit);
                const container = document.getElementById("taskPagination");

                container.querySelector(".first").onclick = () => { currentPage = 1; applyFilters(); };
                container.querySelector(".prev").onclick = () => { if (currentPage > 1) { currentPage--; applyFilters(); } };
                container.querySelector(".next").onclick = () => { if (currentPage < totalPages) { currentPage++; applyFilters(); } };
                container.querySelector(".last").onclick = () => { currentPage = totalPages; applyFilters(); };

                const pagesContainer = container.querySelector(".pages");
                pagesContainer.innerHTML = ""; // clear old

                const windowSize = 2;
                let start = Math.max(1, page - windowSize);
                let end = Math.min(totalPages, page + windowSize);

                if (start > 1) {
                    addPageButton(pagesContainer, 1, page);
                    if (start > 2) addEllipsis(pagesContainer);
                }

                for (let i = start; i <= end; i++) {
                    addPageButton(pagesContainer, i, page);
                }

                if (end < totalPages) {
                    if (end < totalPages - 1) addEllipsis(pagesContainer);
                    addPageButton(pagesContainer, totalPages, page);
                }

                function addPageButton(container, i, current) {
                    const btn = document.createElement("button");
                    btn.textContent = i;
                    btn.className = "page-btn";
                    if (i === current) btn.classList.add("active"); // highlight instead of disable
                    btn.onclick = () => { currentPage = i; applyFilters(); };
                    container.appendChild(btn);
                }

                function addEllipsis(container) {
                    const span = document.createElement("span");
                    span.textContent = "...";
                    container.appendChild(span);
                }
            }


            applyFilters();
        });

    </script>
    <script src="assets/js/profile.js"></script>
    <script>
        // window.onload = function () {
        //     alert('here');
        //     document.querySelectorAll('td.task-date').forEach(cell => {
        //         cell.textContent = formatDate(cell.textContent);
        //     });
        // }

        window.onload = function () {

            document.querySelectorAll('td.task-date').forEach(cell => {
                cell.textContent = formatDate(cell.textContent);
            });

            document.querySelectorAll('td.task-duration').forEach(cell => {
                cell.textContent = formatTime(cell.textContent);
            });

        }

        // Date formatting function
        function formatDate(dateString) {
            const parts = dateString.split('-'); // ["YYYY", "MM", "DD"]
            return `${parts[2]}-${parts[1]}-${parts[0]}`; // "DD-MM-YYYY"
        }

        // Duration formatting function
        function formatTime(timeString) {
            return timeString.slice(0, 5); // Converts '02:30:00' to '02:30'
        }


    </script>
    <!-- <script src="assets/js/add.js"></script> -->
    <script src="assets/js/alert.js"></script>
    <script src="assets/js/approve.js"></script>
    <script src="assets/js/main.js"></script>

    <!-- Multiple Task Script -->
    <script>
        document.getElementById('select-all').addEventListener('change', function () {
            const allCheckboxes = document.querySelectorAll('input.select-task');
            allCheckboxes.forEach(cb => cb.checked = this.checked);
        });
    </script>

    <style>
        /* Disable text selection */
        body {
            user-select: none;
        }
    </style>

    <script>
        // Disable right-click
        document.addEventListener('contextmenu', function (e) {
            e.preventDefault();
        });

        // Disable specific key combinations
        document.addEventListener('keydown', function (e) {
            // F12
            if (e.key === "F12") {
                e.preventDefault();
            }
            // Ctrl+Shift+I / Ctrl+Shift+J
            if (e.ctrlKey && e.shiftKey && (e.key.toUpperCase() === 'I' || e.key.toUpperCase() === 'J')) {
                e.preventDefault();
            }
            // Ctrl+U
            if (e.ctrlKey && e.key.toUpperCase() === 'U') {
                e.preventDefault();
            }
        });

        // Disable copy
        document.addEventListener('copy', function (e) {
            e.preventDefault();
        });
    </script>




</body>

</html>