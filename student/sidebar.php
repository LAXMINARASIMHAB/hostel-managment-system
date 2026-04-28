<div class="bg-dark text-white p-3" style="height:100vh;width:220px;position:fixed;">

<h4>Student Panel</h4>

<hr>

<style>
.sidebar-link {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    display: block;
    padding: 10px 15px;
    border-radius: 10px;
    transition: all 0.3s ease;
    margin-bottom: 5px;
}

.sidebar-link:hover {
    background: rgba(255,255,255,0.1);
    color: white;
}

.btn-premium-logout {
    background: linear-gradient(135deg, #b30000 0%, #ff1a1a 100%);
    color: white !important;
    font-weight: 600;
    border-radius: 50px;
    padding: 10px 20px;
    border: none;
    box-shadow: 0 4px 15px rgba(179, 0, 0, 0.3);
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 12px;
    text-decoration: none;
    display: block;
    text-align: center;
    margin-top: 20px;
}

.btn-premium-logout:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(179, 0, 0, 0.4);
}
</style>

<a href="dashboard.php" class="sidebar-link">Dashboard</a>

<a href="complaint.php" class="sidebar-link">New Complaint</a>

<a href="my_complaints.php" class="sidebar-link">My Complaints</a>

<a href="outpass.php" class="sidebar-link">Outpass Request</a>

<a href="fines.php" class="sidebar-link">My Fines</a>

<a href="../logout.php" class="btn btn-premium-logout">Logout</a>

</div>