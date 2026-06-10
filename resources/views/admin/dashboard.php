<section class="page-panel">
    <div class="page-head space-between">
        <div>
            <p class="eyebrow">Admin dashboard</p>
            <h1>Manage NSC operations</h1>
            <p class="subtitle">Approve bookings, verify payments, manage courts, teams, matches, and review logs.</p>
        </div>
        <button id="admin-refresh" class="button secondary">Refresh</button>
    </div>
    <nav class="tab-list" id="admin-tabs">
        <button type="button" data-target="overview" class="tab active">Overview</button>
        <button type="button" data-target="bookings" class="tab">Bookings</button>
        <button type="button" data-target="payments" class="tab">Payments</button>
        <button type="button" data-target="courts" class="tab">Courts</button>
        <button type="button" data-target="timeslots" class="tab">Time slots</button>
        <button type="button" data-target="teams" class="tab">Teams</button>
        <button type="button" data-target="matches" class="tab">Matches</button>
        <button type="button" data-target="rankings" class="tab">Rankings</button>
        <button type="button" data-target="admins" class="tab">Admins</button>
        <button type="button" data-target="logs" class="tab">Logs</button>
    </nav>

    <section class="admin-panel active" id="section-overview">
        <div class="grid-3">
            <div class="info-card"><span>Bookings</span><strong id="overview-bookings">—</strong></div>
            <div class="info-card"><span>Pending payments</span><strong id="overview-payments">—</strong></div>
            <div class="info-card"><span>Active courts</span><strong id="overview-courts">—</strong></div>
        </div>
    </section>

    <section class="admin-panel" id="section-bookings">
        <div class="section-header">
            <h2>Bookings</h2>
            <button id="reload-bookings" class="button secondary">Reload</button>
        </div>
        <div id="bookings-table" class="table-scroll"></div>
    </section>

    <section class="admin-panel" id="section-payments">
        <div class="section-header">
            <h2>Payments</h2>
            <button id="reload-payments" class="button secondary">Reload</button>
        </div>
        <div id="payments-table" class="table-scroll"></div>
    </section>

    <section class="admin-panel" id="section-courts">
        <div class="section-header">
            <h2>Courts</h2>
            <button id="reload-courts" class="button secondary">Reload</button>
        </div>
        <form id="court-form" class="form-card ajax-form" action="/admin/courts" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <label>Name <input type="text" name="name" required></label>
            <label>Location <input type="text" name="location" required></label>
            <label>Description <textarea name="description" rows="2"></textarea></label>
            <label>Capacity <input type="number" name="capacity" value="10"></label>
            <label>Active <select name="is_active"><option value="1">Yes</option><option value="0">No</option></select></label>
            <button type="submit" class="button">Create court</button>
        </form>
        <div id="courts-table" class="table-scroll"></div>
    </section>

    <section class="admin-panel" id="section-timeslots">
        <div class="section-header">
            <h2>Time slots</h2>
            <button id="reload-timeslots" class="button secondary">Reload</button>
        </div>
        <form id="timeslot-form" class="form-card ajax-form" action="/admin/timeslots" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <label>Court ID <input type="number" name="court_id" required></label>
            <label>Start time <input type="time" name="start_time" required></label>
            <label>End time <input type="time" name="end_time" required></label>
            <label>Price <input type="number" name="price" step="0.01" value="150.00"></label>
            <label>Active <select name="is_active"><option value="1">Yes</option><option value="0">No</option></select></label>
            <button type="submit" class="button">Create slot</button>
        </form>
        <div id="timeslots-table" class="table-scroll"></div>
    </section>

    <section class="admin-panel" id="section-teams">
        <div class="section-header"><h2>Teams & groups</h2><button id="reload-teams" class="button secondary">Reload</button></div>
        <form id="team-form" class="form-card ajax-form" action="/admin/teams" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <label>Name <input type="text" name="name" required></label>
            <label>Group ID <input type="number" name="group_id" required></label>
            <label>Season ID <input type="number" name="season_id" required></label>
            <button type="submit" class="button">Create team</button>
        </form>
        <div class="grid-2">
            <div class="card"><h3>Groups</h3><div id="groups-table" class="table-scroll"></div></div>
            <div class="card"><h3>Seasons</h3><div id="seasons-table" class="table-scroll"></div></div>
        </div>
        <div id="teams-table" class="table-scroll"></div>
    </section>

    <section class="admin-panel" id="section-matches">
        <div class="section-header"><h2>Matches</h2><button id="reload-matches" class="button secondary">Reload</button></div>
        <form id="match-form" class="form-card ajax-form" action="/admin/matches" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <label>Home team ID <input type="number" name="home_team_id" required></label>
            <label>Away team ID <input type="number" name="away_team_id" required></label>
            <label>Season ID <input type="number" name="season_id" required></label>
            <label>Group ID <input type="number" name="group_id" required></label>
            <label>Scheduled at <input type="datetime-local" name="scheduled_at" required></label>
            <button type="submit" class="button">Schedule match</button>
        </form>
        <div id="matches-table" class="table-scroll"></div>
    </section>

    <section class="admin-panel" id="section-rankings">
        <h2>Ranking calculator</h2>
        <form id="admin-rankings-form" class="inline-form">
            <label>Season ID <input type="number" name="season_id" value="1" min="1" required></label>
            <label>Group ID <input type="number" name="group_id" value="1" min="1" required></label>
            <button type="submit" class="button secondary">Load rankings</button>
        </form>
        <div id="admin-rankings-list" class="table-scroll"></div>
    </section>

    <section class="admin-panel" id="section-admins">
        <div class="section-header"><h2>Admin management</h2><button id="reload-admins" class="button secondary">Reload</button></div>
        <form id="admin-form" class="form-card ajax-form" action="/admin/admins" method="post">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
            <label>Name <input type="text" name="name" required></label>
            <label>Email <input type="email" name="email" required></label>
            <label>Password <input type="password" name="password" required></label>
            <label>Role ID <input type="number" name="role_id" required></label>
            <button type="submit" class="button">Create admin</button>
        </form>
        <div id="admins-table" class="table-scroll"></div>
    </section>

    <section class="admin-panel" id="section-logs">
        <div class="section-header"><h2>Activity logs</h2><button id="reload-logs" class="button secondary">Reload</button></div>
        <div id="logs-table" class="table-scroll"></div>
    </section>
</section>

<script>
    const adminSections = document.querySelectorAll('.admin-panel');
    const tabs = document.querySelectorAll('#admin-tabs button');

    function showSection(name) {
        adminSections.forEach(section => section.classList.toggle('active', section.id === `section-${name}`));
        tabs.forEach(tab => tab.classList.toggle('active', tab.dataset.target === name));
    }

    document.getElementById('admin-tabs').addEventListener('click', event => {
        const button = event.target.closest('button[data-target]');
        if (!button) return;
        showSection(button.dataset.target);
    });

    async function loadOverview() {
        const bookings = await requestJson('/admin/bookings');
        const payments = await requestJson('/admin/payments');
        const courts = await requestJson('/admin/courts');
        document.getElementById('overview-bookings').textContent = (bookings.bookings || []).length;
        document.getElementById('overview-payments').textContent = (payments.payments || []).filter(item => item.status === 'pending').length;
        document.getElementById('overview-courts').textContent = (courts.courts || []).length;
    }

    async function loadBookings() {
        const response = await requestJson('/admin/bookings');
        document.getElementById('bookings-table').innerHTML = buildTableHtml(response.bookings || [], ['id', 'customer_name', 'booking_date', 'status_label', 'payment_status', 'payment_reference'], {
            id: 'ID',
            customer_name: 'Customer',
            booking_date: 'Date',
            status_label: 'Status',
            payment_status: 'Payment',
            payment_reference: 'Reference'
        }, false, booking => {
            if (booking.payment_status !== 'verified') {
                if (booking.payment_id) {
                    return `<button class="small-button" data-action="verify-payment" data-id="${booking.payment_id}">Verify payment</button>`;
                }
                return '<span class="muted">No payment linked</span>';
            }
            return `<button class="small-button" data-action="approve-booking" data-id="${booking.id}">Approve</button><button class="small-button secondary" data-action="reject-booking" data-id="${booking.id}">Reject</button>`;
        });
        attachAdminActionButtons(document.getElementById('bookings-table'));
    }

    async function loadPayments() {
        const response = await requestJson('/admin/payments');
        document.getElementById('payments-table').innerHTML = buildTableHtml(response.payments || [], ['id', 'customer_name', 'booking_date', 'amount', 'status', 'payment_reference'], {
            id: 'ID',
            customer_name: 'Customer',
            booking_date: 'Booking date',
            amount: 'Amount',
            status: 'Status',
            payment_reference: 'Reference'
        }, false, payment => {
            const buttons = [];
            buttons.push(`<button class="small-button" data-action="verify-payment" data-id="${payment.id}">Verify</button>`);
            buttons.push(`<button class="small-button secondary" data-action="reject-payment" data-id="${payment.id}">Reject</button>`);
            return buttons.join(' ');
        });
        attachAdminActionButtons(document.getElementById('payments-table'));
    }

    async function loadCourts() {
        const response = await requestJson('/admin/courts');
        document.getElementById('courts-table').innerHTML = buildTableHtml(response.courts || [], ['id', 'name', 'location', 'capacity', 'is_active'], {
            id: 'ID', name: 'Name', location: 'Location', capacity: 'Capacity', is_active: 'Active'
        }, value => value ? 'Yes' : 'No', court => `<button class="small-button secondary" data-action="delete-court" data-id="${court.id}">Delete</button>`);
        attachAdminActionButtons(document.getElementById('courts-table'));
    }

    async function loadTimeSlots() {
        const response = await requestJson('/admin/timeslots');
        document.getElementById('timeslots-table').innerHTML = buildTableHtml(response.time_slots || [], ['id', 'court_id', 'start_time', 'end_time', 'price', 'is_active'], {
            id: 'ID', court_id: 'Court', start_time: 'From', end_time: 'To', price: 'Price', is_active: 'Active'
        }, value => value ? 'Yes' : 'No', slot => `<button class="small-button secondary" data-action="delete-timeslot" data-id="${slot.id}">Delete</button>`);
        attachAdminActionButtons(document.getElementById('timeslots-table'));
    }

    async function loadTeamsAndGroups() {
        const groups = await requestJson('/admin/groups');
        const seasons = await requestJson('/admin/seasons');
        const teams = await requestJson('/admin/teams');
        document.getElementById('groups-table').innerHTML = buildTableHtml(groups.groups || [], ['id', 'name'], {id:'ID',name:'Group'});
        document.getElementById('seasons-table').innerHTML = buildTableHtml(seasons.seasons || [], ['id', 'name'], {id:'ID',name:'Season'});
        document.getElementById('teams-table').innerHTML = buildTableHtml(teams.teams || [], ['id','name','group_id','season_id'], {id:'ID',name:'Team',group_id:'Group',season_id:'Season'});
    }

    async function loadMatches() {
        const response = await requestJson('/admin/matches');
        document.getElementById('matches-table').innerHTML = buildTableHtml(response.matches || [], ['id','home_team_id','away_team_id','scheduled_at','status'], {id:'ID',home_team_id:'Home',away_team_id:'Away',scheduled_at:'When',status:'Status'});
    }

    async function loadRankings() {
        const form = document.getElementById('admin-rankings-form');
        const data = new FormData(form);
        const season = data.get('season_id');
        const group = data.get('group_id');
        const response = await requestJson(`/admin/rankings?season_id=${season}&group_id=${group}`);
        document.getElementById('admin-rankings-list').innerHTML = buildTableHtml(response.rankings || [], ['position','team_name','played','points','goal_difference'], {position:'Pos',team_name:'Team',played:'Played',points:'Pts',goal_difference:'GD'});
    }

    async function loadAdmins() {
        const response = await requestJson('/admin/admins');
        document.getElementById('admins-table').innerHTML = buildTableHtml(response.admins || [], ['id','name','email','role_id'], {id:'ID',name:'Name',email:'Email',role_id:'Role'});
    }

    async function loadLogs() {
        const response = await requestJson('/admin/logs');
        document.getElementById('logs-table').innerHTML = buildTableHtml(response.logs || [], ['id','actor_type','action','target_type','target_id','created_at'], {id:'ID',actor_type:'Actor',action:'Action',target_type:'Target',target_id:'Target ID',created_at:'When'});
    }

    function attachAdminActionButtons(container) {
        container.querySelectorAll('button[data-action]').forEach(button => {
            button.onclick = async () => {
                const id = button.dataset.id;
                const action = button.dataset.action;
                if (action === 'approve-booking') {
                    await postAction(`/admin/bookings/${id}/approve`);
                } else if (action === 'reject-booking') {
                    await postAction(`/admin/bookings/${id}/reject`, {reason: 'Rejected by admin'});
                } else if (action === 'verify-payment') {
                    await postAction(`/admin/payments/${id}/verify`);
                } else if (action === 'reject-payment') {
                    await postAction(`/admin/payments/${id}/reject`, {note: 'Rejected by admin'});
                } else if (action === 'delete-court') {
                    await postAction(`/admin/courts/${id}/delete`);
                } else if (action === 'delete-timeslot') {
                    await postAction(`/admin/timeslots/${id}/delete`);
                }
                await refreshAdminData();
            };
        });
    }

    async function postAction(url, payload = {}) {
        const formData = new URLSearchParams();
        formData.append('_csrf', window.NSC.csrfToken);
        Object.entries(payload).forEach(([key, value]) => formData.append(key, value));
        const response = await fetch(url, {method: 'POST', credentials: 'same-origin', body: formData});
        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.error || 'Action failed');
        }
        showToast('Action completed successfully.');
    }

    async function refreshAdminData() {
        await loadOverview();
        await loadBookings();
        await loadPayments();
        await loadCourts();
        await loadTimeSlots();
        await loadTeamsAndGroups();
        await loadMatches();
        await loadAdmins();
        await loadLogs();
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('admin-tabs').querySelectorAll('button').forEach(button => {
            button.addEventListener('click', () => showSection(button.dataset.target));
        });

        document.getElementById('admin-refresh').addEventListener('click', refreshAdminData);
        document.getElementById('reload-bookings').addEventListener('click', loadBookings);
        document.getElementById('reload-payments').addEventListener('click', loadPayments);
        document.getElementById('reload-courts').addEventListener('click', loadCourts);
        document.getElementById('reload-timeslots').addEventListener('click', loadTimeSlots);
        document.getElementById('reload-teams').addEventListener('click', loadTeamsAndGroups);
        document.getElementById('reload-matches').addEventListener('click', loadMatches);
        document.getElementById('reload-admins').addEventListener('click', loadAdmins);
        document.getElementById('reload-logs').addEventListener('click', loadLogs);

        document.getElementById('court-form').addEventListener('submit', async event => {
            event.preventDefault();
            await submitForm(event.target, {successMessage: 'Court created.'});
            await loadCourts();
        });

        document.getElementById('timeslot-form').addEventListener('submit', async event => {
            event.preventDefault();
            await submitForm(event.target, {successMessage: 'Time slot created.'});
            await loadTimeSlots();
        });

        document.getElementById('team-form').addEventListener('submit', async event => {
            event.preventDefault();
            await submitForm(event.target, {successMessage: 'Team created.'});
            await loadTeamsAndGroups();
        });

        document.getElementById('match-form').addEventListener('submit', async event => {
            event.preventDefault();
            await submitForm(event.target, {successMessage: 'Match scheduled.'});
            await loadMatches();
        });

        document.getElementById('admin-rankings-form').addEventListener('submit', async event => {
            event.preventDefault();
            await loadRankings();
        });

        document.getElementById('admin-form').addEventListener('submit', async event => {
            event.preventDefault();
            await submitForm(event.target, {successMessage: 'Admin account created.'});
            await loadAdmins();
        });

        refreshAdminData();
    });
</script>
