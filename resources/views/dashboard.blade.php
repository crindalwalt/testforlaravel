<x-dashboard-layout>


    <section class="metrics-grid">
        <div class="metric-card">
            <i class="metric-icon fas fa-palette"></i>
            <div class="metric-value">124</div>
            <div class="metric-label">Total Artworks</div>
        </div>
        <div class="metric-card">
            <i class="metric-icon fas fa-dollar-sign"></i>
            <div class="metric-value">$85k</div>
            <div class="metric-label">Total Sales (MTD)</div>
        </div>
        <div class="metric-card">
            <i class="metric-icon fas fa-user-tie"></i>
            <div class="metric-value">18</div>
            <div class="metric-label">Featured Artists</div>
        </div>
        <div class="metric-card">
            <i class="metric-icon fas fa-ticket-alt"></i>
            <div class="metric-value">3</div>
            <div class="metric-label">Upcoming Events</div>
        </div>
    </section>

    <section class="content-grid">
        <div class="section-card recent-activity">
            <h2>Recent Art Inquiries</h2>
            <ul class="notion-list">
                <li>
                    <span class="status new">NEW</span>
                    **"Untitled Abstraction"** by L. Chen
                    <span class="date">3 min ago</span>
                </li>
                <li>
                    <span class="status pending">PENDING</span>
                    **"Desert Sunset"** by R. Khan
                    <span class="date">1 hr ago</span>
                </li>
                <li>
                    <span class="status closed">CLOSED</span>
                    **"Cityscape No. 5"** - Sale Confirmed
                    <span class="date">4 hrs ago</span>
                </li>
                <li>
                    <span class="status new">NEW</span>
                    **"Sculpture 2023"** - Shipping Inquiry
                    <span class="date">Yesterday</span>
                </li>
            </ul>
            <a href="#" class="view-all-link">View All Inquiries →</a>
        </div>

        <div class="section-card upcoming-events">
            <h2>Events Calendar</h2>
            <div class="event-item">
                <div class="event-date">**05** Nov</div>
                <div class="event-details">
                    **New Perspectives Exhibition**
                    <p>VIP Preview Evening, 6:00 PM</p>
                </div>
            </div>
            <div class="event-item">
                <div class="event-date">**18** Nov</div>
                <div class="event-details">
                    **Artist Talk: Maya Santos**
                    <p>Studio Session A, 2:00 PM</p>
                </div>
            </div>
            <a href="#" class="view-all-link">Manage Schedule →</a>
        </div>

        <div class="section-card inventory-status">
            <h2>Inventory Status</h2>
            <div class="status-bars">
                <div class="status-bar painting-bar">
                    **Paintings:** 68/100
                    <div class="progress" style="width: 68%;"></div>
                </div>
                <div class="status-bar sculpture-bar">
                    **Sculptures:** 15/25
                    <div class="progress" style="width: 60%;"></div>
                </div>
                <div class="status-bar photography-bar">
                    **Photography:** 41/50
                    <div class="progress" style="width: 82%;"></div>
                </div>
            </div>
        </div>
    </section>




</x-dashboard-layout>
