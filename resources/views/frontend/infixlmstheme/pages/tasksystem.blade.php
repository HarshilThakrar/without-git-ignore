<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Task Management System</title>
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #f94144;
            --light: #f8f9fa;
            --dark: #212529;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--dark);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Dashboard Styles */
        .dashboard {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 20px;
        }
        
        .profile-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .profile-card img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid var(--primary);
        }
        
        .profile-card h2 {
            margin-bottom: 5px;
            color: var(--primary);
        }
        
        .profile-card p {
            color: #6c757d;
            margin-bottom: 15px;
        }
        
        .stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            width: 100%;
        }
        
        .stat {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat h3 {
            font-size: 24px;
            color: var(--primary);
        }
        
        .stat p {
            font-size: 12px;
            color: #6c757d;
        }
        
        /* Tasks Section */
        .tasks-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .section-title {
            margin-bottom: 15px;
            color: var(--primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .task-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .task-card {
            border-left: 4px solid var(--primary);
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .task-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .task-info h4 {
            margin-bottom: 5px;
        }
        
        .task-info p {
            font-size: 12px;
            color: #6c757d;
        }
        
        .task-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-in-progress {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        
        .status-pending {
            background: #f8d7da;
            color: #721c24;
        }
        
        /* KPI Section */
        .kpi-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .radar-chart {
            width: 100%;
            height: 400px;
            margin: 20px 0;
            background: #f8f9fa;
            border-radius: 8px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #6c757d;
        }
        
        .progress-bars {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .progress-item {
            margin-bottom: 10px;
        }
        
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .progress-bar {
            height: 10px;
            background: #e9ecef;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            border-radius: 5px;
            background: var(--primary);
        }
        
        /* Notifications */
        .notifications {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .notification {
            display: flex;
            align-items: flex-start;
            padding: 10px;
            border-radius: 8px;
            background: #f8f9fa;
        }
        
        .notification-icon {
            margin-right: 10px;
            color: var(--primary);
        }
        
        .notification-content h5 {
            margin-bottom: 5px;
        }
        
        .notification-content p {
            font-size: 12px;
            color: #6c757d;
        }
        
        /* Forms */
        .form-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }
        
        .select-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            background: white;
        }
        
        .date-picker {
            display: flex;
            gap: 10px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .btn-primary {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--secondary);
        }
        
        /* Tables */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table th {
            background: #f8f9fa;
            font-weight: 600;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-gold {
            background: linear-gradient(135deg, #ffd700, #daa520);
            color: #000;
        }
        
        .badge-silver {
            background: linear-gradient(135deg, #c0c0c0, #a8a8a8);
            color: #000;
        }
        
        .badge-bronze {
            background: linear-gradient(135deg, #cd7f32, #b87333);
            color: #000;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Task Management System</h1>
        
        <!-- Dashboard View -->
        <div class="dashboard">
            <div class="profile-card">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User Profile">
                <h2>John Doe</h2>
                <p>Freelancer | Level 3</p>
                <div class="stats">
                    <div class="stat">
                        <h3>24</h3>
                        <p>Tasks Completed</p>
                    </div>
                    <div class="stat">
                        <h3>86%</h3>
                        <p>KPI Score</p>
                    </div>
                </div>
            </div>
            
            <div class="main-content">
                <div class="tasks-section">
                    <div class="section-title">
                        <h3>Active Tasks/Projects</h3>
                        <!-- <button class="btn btn-primary">+ New Task</button> -->
                    </div>
                    <div class="task-list" id="taskList">
                        <!-- Tasks will be added here by JavaScript -->
                    </div>
                </div>
                
                <div class="kpi-section">
                    <h3 class="section-title">Performance Metrics</h3>
                    <div class="radar-chart" style="height: 200px; margin: 20px auto; max-width: 400px;">
                        <canvas id="myRadarChart" width="400" height="400"></canvas>
                    </div>

                    <div class="progress-bars">
                        <div class="progress-item">
                            <div class="progress-label">
                                <span>Timeliness</span>
                                <span>85%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 85%;"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-label">
                                <span>Quality</span>
                                <span>92%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 92%;"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-label">
                                <span>Innovation</span>
                                <span>78%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 78%;"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-label">
                                <span>Communication</span>
                                <span>90%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 90%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="notifications">
                    <h3 class="section-title">Notifications</h3>
                    <div class="notification-list" id="notificationList">
                        <!-- Notifications will be added here by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
        
        <!-- KRA Setup Form -->
        <!-- <div class="form-container" id="kraForm" style="display: none;">
            <h2>Create New Task</h2>
            <form id="taskForm">
                <div class="form-group">
                    <label for="taskName">Task/Project Name</label>
                    <input type="text" class="form-control" id="taskName" required>
                </div>
                
                <div class="form-group">
                    <label for="taskType">Task Type</label>
                    <select class="select-control" id="taskType" required>
                        <option value="paid">Paid</option>
                        <option value="credit">Credit</option>
                        <option value="internship">Internship</option>
                        <option value="project">Project Work</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="duration">Duration</label>
                    <div class="date-picker">
                        <input type="date" class="form-control" id="startDate" required>
                        <input type="date" class="form-control" id="endDate" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Key Responsibility Areas (KRAs)</label>
                    <div id="kraList">
                        <div class="kra-item" style="margin-bottom: 5px;">
                            <input type="text" class="form-control" placeholder="Enter KRA" required>
                        </div>
                    </div>
                    <button type="button" class="btn" onclick="addKRAField()" style="margin-top: 5px;">+ Add KRA</button>
                </div>
                
                <div class="form-group">
                    <label>Key Performance Indicators (KPIs)</label>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>KPI Metric</th>
                                <th>Weight (%)</th>
                                <th>Expected Benchmark</th>
                            </tr>
                        </thead>
                        <tbody id="kpiTableBody">
                            <tr>
                                <td><input type="text" class="form-control" value="Timeliness" required></td>
                                <td><input type="number" class="form-control" value="25" min="1" max="100" required></td>
                                <td><input type="text" class="form-control" value="On-time submission" required></td>
                            </tr>
                            <tr>
                                <td><input type="text" class="form-control" value="Quality" required></td>
                                <td><input type="number" class="form-control" value="35" min="1" max="100" required></td>
                                <td><input type="text" class="form-control" value="Meets design specs" required></td>
                            </tr>
                            <tr>
                                <td><input type="text" class="form-control" value="Innovation" required></td>
                                <td><input type="number" class="form-control" value="15" min="1" max="100" required></td>
                                <td><input type="text" class="form-control" value="New idea inclusion" required></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" class="btn" onclick="addKPIRow()">+ Add KPI</button>
                </div>
                
                <div class="form-group">
                    <label for="skills">Skills Required</label>
                    <input type="text" class="form-control" id="skills" placeholder="Enter skills separated by commas">
                </div>
                
                <div class="form-group">
                    <label for="level">Level</label>
                    <select class="select-control" id="level" required>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="expert">Expert</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="deliverable">Deliverable Format</label>
                    <select class="select-control" id="deliverable" required>
                        <option value="pdf">PDF</option>
                        <option value="jpeg">JPEG</option>
                        <option value="zip">ZIP</option>
                        <option value="link">Link Upload</option>
                        <option value="code">Code</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="reward">Payment/Credit</label>
                    <input type="number" class="form-control" id="reward" placeholder="Enter amount or credits">
                </div>
                
                <button type="submit" class="btn btn-primary">Create Task</button>
                <button type="button" class="btn" onclick="hideForm()" style="margin-left: 10px;">Cancel</button>
            </form>
        </div> -->
        
        <!-- Task Progress View -->
        <div class="form-container" id="taskProgressView" style="display: none;">
            <h2>Task Progress</h2>
            <div class="form-group">
                <label>Task Name</label>
                <p id="viewTaskName">Social Media Post Design</p>
            </div>
            
            <div class="form-group">
                <label>KRA Summary</label>
                <ul id="viewKraList">
                    <li>Design 10 social media posts</li>
                    <li>Ensure brand consistency</li>
                    <li>Optimize for each platform</li>
                </ul>
            </div>
            
            <div class="form-group">
                <label>KPI Progress</label>
                <div class="progress-bars" id="viewKpiProgress">
                    <!-- KPI progress bars will be added here -->
                </div>
            </div>
            
            <div class="form-group">
                <label>Deadline</label>
                <p id="viewDeadline">June 15, 2023 (3 days remaining)</p>
            </div>
            
            <div class="form-group">
                <label>Upload Work</label>
                <input type="file" class="form-control">
                <small class="text-muted">Upload your completed work here</small>
            </div>
            
            <div class="form-group">
                <label>Communication</label>
                <div class="chat-box" style="height: 150px; border: 1px solid #ced4da; border-radius: 4px; padding: 10px; overflow-y: auto; margin-bottom: 10px;">
                    <div class="message">
                        <strong>Client:</strong> Please ensure the colors match our brand guidelines.
                    </div>
                    <div class="message">
                        <strong>You:</strong> Understood. I'll follow the color palette provided.
                    </div>
                </div>
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Type your message...">
                    <button class="btn btn-primary">Send</button>
                </div>
            </div>
            
            <div class="form-group">
                <label>Feedback Logs</label>
                <div class="feedback-logs" style="max-height: 200px; overflow-y: auto;">
                    <div class="feedback-item" style="padding: 10px; border-bottom: 1px solid #dee2e6;">
                        <strong>June 10, 2023:</strong> Initial submission received. Good start but needs more variety in designs.
                    </div>
                </div>
            </div>
            
            <button class="btn btn-primary">Submit Task</button>
            <button class="btn" onclick="hideTaskView()" style="margin-left: 10px;">Back to Dashboard</button>
        </div>
        
        <!-- Certificate View -->
        <div class="form-container" id="certificateView" style="display: none; text-align: center;">
            <h2>Certificate of Completion</h2>
            <div style="border: 2px solid #4361ee; padding: 30px; border-radius: 10px; background: #f8f9fa; margin: 20px 0;">
                <h3 style="color: #4361ee;">Task Performance Certificate</h3>
                <p>This certifies that</p>
                <h2 style="margin: 10px 0;">John Doe</h2>
                <p>has successfully completed the task</p>
                <h4 style="margin: 10px 0; color: #4361ee;">"Social Media Post Design"</h4>
                <p>with an overall performance score of</p>
                <div class="badge badge-gold" style="font-size: 24px; margin: 15px auto; width: fit-content;">86%</div>
                
                <div style="display: flex; justify-content: space-around; margin: 30px 0;">
                    <div>
                        <p><strong>Start Date:</strong> June 1, 2023</p>
                    </div>
                    <div>
                        <p><strong>End Date:</strong> June 15, 2023</p>
                    </div>
                </div>
                
                <div style="margin: 20px 0;">
                    <h4>KPI Performance</h4>
                    <div class="radar-chart" style="height: 200px; margin: 20px auto; max-width: 400px;">
                        <p>Radar Chart Visualization</p>
                    </div>
                </div>
                
                <div style="margin-top: 30px; display: flex; justify-content: space-around;">
                    <div>
                        <p>_________________________</p>
                        <p><strong>Client Representative</strong></p>
                    </div>
                    <div>
                        <p>_________________________</p>
                        <p><strong>Platform Authority</strong></p>
                    </div>
                </div>
            </div>
            
            <button class="btn btn-primary">Download PDF</button>
            <button class="btn" onclick="hideCertificateView()" style="margin-left: 10px;">Back to Dashboard</button>
        </div>
    </div>

    <script>

    // Sample data
    const tasks = [
        {
            id: 1,
            name: "Social Media Post Design",
            type: "paid",
            deadline: "2023-06-15",
            status: "in-progress",
            kpis: [
                { name: "Timeliness", progress: 85 },
                { name: "Quality", progress: 70 },
                { name: "Innovation", progress: 60 }
            ],
            kras: [
                "Design 10 social media posts",
                "Ensure brand consistency",
                "Optimize for each platform"
            ]
        },
        {
            id: 2,
            name: "Website SEO Optimization",
            type: "project",
            deadline: "2023-06-20",
            status: "pending",
            kpis: [
                { name: "Timeliness", progress: 30 },
                { name: "Quality", progress: 20 },
                { name: "Communication", progress: 50 }
            ],
            kras: [
                "Analyze website structure",
                "Implement SEO best practices",
                "Provide optimization report"
            ]
        },
        {
            id: 3,
            name: "Mobile App UI Design",
            type: "credit",
            deadline: "2023-05-30",
            status: "completed",
            kpis: [
                { name: "Timeliness", progress: 100 },
                { name: "Quality", progress: 95 },
                { name: "Innovation", progress: 90 }
            ],
            kras: [
                "Create wireframes",
                "Design UI components",
                "Prepare style guide"
            ]
        }
    ];

    const notifications = [
        {
            id: 1,
            title: "New Feedback Received",
            message: "Client has provided feedback on your Social Media Post Design task",
            date: "2023-06-10",
            read: false
        },
        {
            id: 2,
            title: "Task Deadline Approaching",
            message: "Website SEO Optimization task deadline is in 5 days",
            date: "2023-06-15",
            read: true
        },
        {
            id: 3,
            title: "Certificate Generated",
            message: "Your certificate for Mobile App UI Design is now available",
            date: "2023-05-30",
            read: true
        }
    ];

    // DOM elements
    const taskList = document.getElementById('taskList');
    const notificationList = document.getElementById('notificationList');
    const kraForm = document.getElementById('kraForm');
    const taskForm = document.getElementById('taskForm');
    const taskProgressView = document.getElementById('taskProgressView');
    const certificateView = document.getElementById('certificateView');
    const newTaskBtn = document.querySelector('.tasks-section .btn-primary');

    // Initialize the dashboard
    function initDashboard() {
        renderTaskList();
        renderNotifications();
        setupEventListeners();
    }

    // Setup all event listeners
    function setupEventListeners() {
        // New Task button
        newTaskBtn.addEventListener('click', showForm);
        
        // Form submission
        taskForm.addEventListener('submit', handleFormSubmit);
        
        // Task submission in progress view
        const submitTaskBtn = taskProgressView.querySelector('.btn-primary');
        submitTaskBtn.addEventListener('click', submitTask);
        
        // Download certificate button
        const downloadCertBtn = certificateView.querySelector('.btn-primary');
        downloadCertBtn.addEventListener('click', downloadCertificate);
    }

    // Render task list
    function renderTaskList() {
        taskList.innerHTML = '';
        tasks.forEach(task => {
            const taskCard = document.createElement('div');
            taskCard.className = `task-card`;
            
            const taskInfo = document.createElement('div');
            taskInfo.className = 'task-info';
            taskInfo.innerHTML = `
                <h4>${task.name}</h4>
                <p>${formatDate(task.deadline)} | ${formatTaskType(task.type)}</p>
            `;
            
            const taskStatus = document.createElement('div');
            taskStatus.className = `task-status status-${task.status.replace(' ', '-')}`;
            taskStatus.textContent = formatStatus(task.status);
            
            taskCard.appendChild(taskInfo);
            taskCard.appendChild(taskStatus);
            
            // Add click event to view task details
            taskCard.addEventListener('click', () => {
                viewTask(task.id);
            });
            
            taskList.appendChild(taskCard);
        });
    }

    // Render notifications
    function renderNotifications() {
        notificationList.innerHTML = '';
        notifications.forEach(notification => {
            const notificationItem = document.createElement('div');
            notificationItem.className = `notification ${notification.read ? '' : 'unread'}`;
            notificationItem.innerHTML = `
                <div class="notification-icon">🔔</div>
                <div class="notification-content">
                    <h5>${notification.title}</h5>
                    <p>${notification.message}</p>
                    <small>${formatDate(notification.date)}</small>
                </div>
            `;
            notificationList.appendChild(notificationItem);
        });
    }

    // Format date
    function formatDate(dateString) {
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('en-US', options);
    }

    // Format task type
    function formatTaskType(type) {
        const types = {
            'paid': 'Paid',
            'credit': 'Credit',
            'internship': 'Internship',
            'project': 'Project'
        };
        return types[type] || type;
    }

    // Format status
    function formatStatus(status) {
        const statuses = {
            'in-progress': 'In Progress',
            'completed': 'Completed',
            'pending': 'Pending'
        };
        return statuses[status] || status;
    }

    // Show KRA form
    function showForm() {
        kraForm.style.display = 'block';
        taskProgressView.style.display = 'none';
        certificateView.style.display = 'none';
        // Scroll to form
        kraForm.scrollIntoView({ behavior: 'smooth' });
    }

    // Hide KRA form
    function hideForm() {
        kraForm.style.display = 'none';
    }

    // Add KRA field
    function addKRAField() {
        const kraList = document.getElementById('kraList');
        const newKRA = document.createElement('div');
        newKRA.className = 'kra-item';
        newKRA.style.marginBottom = '5px';
        newKRA.innerHTML = '<input type="text" class="form-control" placeholder="Enter KRA" required>';
        kraList.appendChild(newKRA);
    }

    // Add KPI row
    function addKPIRow() {
        const tbody = document.getElementById('kpiTableBody');
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td><input type="text" class="form-control" placeholder="Metric name" required></td>
            <td><input type="number" class="form-control" placeholder="Weight" min="1" max="100" required></td>
            <td><input type="text" class="form-control" placeholder="Expected benchmark" required></td>
        `;
        tbody.appendChild(newRow);
    }

    // View task details
    function viewTask(taskId) {
        const task = tasks.find(t => t.id === taskId);
        if (!task) return;

        // Update task progress view
        document.getElementById('viewTaskName').textContent = task.name;
        
        // Update KRA list
        const kraList = document.getElementById('viewKraList');
        kraList.innerHTML = '';
        task.kras.forEach(kra => {
            const li = document.createElement('li');
            li.textContent = kra;
            kraList.appendChild(li);
        });
        
        // Update KPI progress
        const kpiProgress = document.getElementById('viewKpiProgress');
        kpiProgress.innerHTML = '';
        
        task.kpis.forEach(kpi => {
            const progressItem = document.createElement('div');
            progressItem.className = 'progress-item';
            progressItem.innerHTML = `
                <div class="progress-label">
                    <span>${kpi.name}</span>
                    <span>${kpi.progress}%</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: ${kpi.progress}%;"></div>
                </div>
            `;
            kpiProgress.appendChild(progressItem);
        });
        
        // Update deadline
        const deadlineText = `${formatDate(task.deadline)} (${getDaysRemaining(task.deadline)} days remaining)`;
        document.getElementById('viewDeadline').textContent = deadlineText;
        
        // Show task progress view
        taskProgressView.style.display = 'block';
        kraForm.style.display = 'none';
        certificateView.style.display = 'none';
        // Scroll to view
        taskProgressView.scrollIntoView({ behavior: 'smooth' });
    }

    // Calculate days remaining for deadline
    function getDaysRemaining(deadline) {
        const today = new Date();
        const deadlineDate = new Date(deadline);
        const diffTime = deadlineDate - today;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        return diffDays > 0 ? diffDays : 0;
    }

    // Hide task view
    function hideTaskView() {
        taskProgressView.style.display = 'none';
    }

    // Show certificate view
    function showCertificateView() {
        certificateView.style.display = 'block';
        kraForm.style.display = 'none';
        taskProgressView.style.display = 'none';
        // Scroll to view
        certificateView.scrollIntoView({ behavior: 'smooth' });
    }

    // Hide certificate view
    function hideCertificateView() {
        certificateView.style.display = 'none';
    }

    function validateKPIWeights() {
    const kpiRows = document.querySelectorAll('#kpiTableBody tr');
    let totalWeight = 0;
    
    kpiRows.forEach(row => {
        const weightInput = row.querySelector('input[type="number"]');
        totalWeight += parseInt(weightInput.value) || 0;
    });
    
    if (totalWeight !== 100) {
        alert(`KPI weights must sum to 100%. Current total: ${totalWeight}%`);
        return false;
    }
    return true;
}

function addKPITemplate(templateName) {
    const templates = {
        'design': [
            { name: 'Creativity', weight: 30, benchmark: 'Original concepts' },
            { name: 'Technical Quality', weight: 40, benchmark: 'Production-ready files' },
            { name: 'Client Satisfaction', weight: 30, benchmark: 'Positive feedback' }
        ],
        'development': [
            { name: 'Code Quality', weight: 40, benchmark: 'Clean, documented code' },
            { name: 'Functionality', weight: 40, benchmark: 'All features working' },
            { name: 'Performance', weight: 20, benchmark: 'Meets speed benchmarks' }
        ]
    };
    
    const template = templates[templateName];
    if (!template) return;
    
    const tbody = document.getElementById('kpiTableBody');
    tbody.innerHTML = ''; // Clear existing KPIs
    
    template.forEach(kpi => {
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td><input type="text" class="form-control" value="${kpi.name}" required></td>
            <td><input type="number" class="form-control" value="${kpi.weight}" min="1" max="100" required></td>
            <td><input type="text" class="form-control" value="${kpi.benchmark}" required></td>
        `;
        tbody.appendChild(newRow);
    });
}

    // Handle form submission
    function handleFormSubmit(e) {
        e.preventDefault();
        if (!validateKPIWeights()) {
        return;
    }
        
        // Get form values
        const taskName = document.getElementById('taskName').value;
        const taskType = document.getElementById('taskType').value;
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        // Get KRAs
        const kraInputs = document.querySelectorAll('#kraList input');
        const kras = Array.from(kraInputs).map(input => input.value);
        
        // Get KPIs
        const kpiRows = document.querySelectorAll('#kpiTableBody tr');
        const kpis = Array.from(kpiRows).map(row => {
            const inputs = row.querySelectorAll('input');
            return {
                name: inputs[0].value,
                weight: inputs[1].value,
                benchmark: inputs[2].value
            };
        });
        
        // Create new task
        const newTask = {
            id: tasks.length + 1,
            name: taskName,
            type: taskType,
            deadline: endDate,
            status: "pending",
            kpis: kpis.map(kpi => ({
                name: kpi.name,
                progress: 0 // Initial progress
            })),
            kras: kras
        };
        
        // Add to tasks array
        tasks.push(newTask);
        
        // Reset form
        taskForm.reset();
        document.getElementById('kraList').innerHTML = `
            <div class="kra-item" style="margin-bottom: 5px;">
                <input type="text" class="form-control" placeholder="Enter KRA" required>
            </div>
        `;
        
        // Show success message
        alert('Task created successfully!');
        
        // Hide form and refresh task list
        hideForm();
        renderTaskList();
    }

    // Submit task in progress view
    function submitTask() {
        const taskName = document.getElementById('viewTaskName').textContent;
        const confirmSubmit = confirm(`Are you sure you want to submit "${taskName}"?`);
        
        if (confirmSubmit) {
            // In a real app, you would send this to the server
            alert('Task submitted successfully!');
            
            // Mark as completed and show certificate
            const taskId = tasks.findIndex(t => t.name === taskName);
            if (taskId !== -1) {
                tasks[taskId].status = "completed";
                // Update KPIs to 100% for demo
                tasks[taskId].kpis.forEach(kpi => kpi.progress = 100);
            }
            
            // Show certificate
            showCertificateView();
            renderTaskList();
        }
    }

    // Download certificate
    function downloadCertificate() {
        alert('Certificate downloaded! (In a real app, this would generate a PDF)');
    }
    function downloadCertificate() {
        // Show loading message
        const originalText = certificateView.querySelector('.btn-primary').textContent;
        certificateView.querySelector('.btn-primary').textContent = 'Generating PDF...';
        
        // Use html2canvas to capture the certificate content
        const certificateContent = certificateView.querySelector('div[style*="border: 2px solid #4361ee"]');
        
        // Options for html2canvas to improve quality
        const options = {
            scale: 2, // Higher scale for better quality
            logging: false,
            useCORS: true,
            allowTaint: true
        };
        
        html2canvas(certificateContent, options).then(canvas => {
            // Restore button text
            certificateView.querySelector('.btn-primary').textContent = originalText;
            
            const imgData = canvas.toDataURL('image/png', 1.0);
            const pdf = new jspdf.jsPDF({
                orientation: 'landscape',
                unit: 'mm'
            });
            
            // Calculate dimensions to fit the PDF
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();
            const imgWidth = pageWidth - 20; // 10mm margins on each side
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            
            // Center the image vertically if it's smaller than page height
            const yPosition = (pageHeight - imgHeight) / 2;
            
            pdf.addImage(imgData, 'PNG', 10, yPosition, imgWidth, imgHeight);
            pdf.save('certificate_of_completion.pdf');
        }).catch(error => {
            console.error('Error generating PDF:', error);
            certificateView.querySelector('.btn-primary').textContent = originalText;
            alert('Error generating PDF. Please try again.');
        });
    }
    function formatDateForInput(date) {
    const d = new Date(date);
    let month = '' + (d.getMonth() + 1);
    let day = '' + d.getDate();
    const year = d.getFullYear();

    if (month.length < 2) 
        month = '0' + month;
    if (day.length < 2) 
        day = '0' + day;

    return [year, month, day].join('-');
}
function showForm() {
    kraForm.style.display = 'block';
    taskProgressView.style.display = 'none';
    certificateView.style.display = 'none';
    
    // Set default dates
    const today = new Date();
    const nextWeek = new Date();
    nextWeek.setDate(today.getDate() + 7); // 7 days from today
    
    document.getElementById('startDate').value = formatDateForInput(today);
    document.getElementById('endDate').value = formatDateForInput(nextWeek);
    
    // Scroll to form
    kraForm.scrollIntoView({ behavior: 'smooth' });
}

    // Initialize the dashboard when the page loads
    window.onload = initDashboard;
</script>

<script>
    const ctx = document.getElementById('myRadarChart').getContext('2d');

    const myRadarChart = new Chart(ctx, {
        type: 'radar',
        data: {
            labels: ['Communication', 'Teamwork', 'Problem Solving', 'Creativity', 'Adaptability', 'Time Management'],
            datasets: [{
                label: 'Skill Levels',
                data: [8, 6, 7, 9, 5, 7],
                fill: true,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgb(54, 162, 235)',
                pointBackgroundColor: 'rgb(54, 162, 235)'
            }]
        },
        options: {
            responsive: true,
            elements: {
                line: {
                    borderWidth: 2
                }
            },
            scales: {
                r: {
                    min: 0,
                    max: 10,
                    ticks: {
                        stepSize: 2
                    }
                }
            }
        }
    });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
</body>
</html>