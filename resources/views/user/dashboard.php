<section class="page-panel dashboard-panel">
    <div class="page-head space-between">
        <div>
            <p class="eyebrow">User dashboard</p>
            <h1>Book courts and manage your team</h1>
            <p class="subtitle">Request a booking, review past reservations, and view team rankings.</p>
        </div>
        <button id="refresh-all" class="button secondary">Refresh all</button>
    </div>
    <div class="stats-grid grid-3">
        <div class="info-card"><span>Active courts</span><strong id="stat-courts">Loading...</strong></div>
        <div class="info-card"><span>Your bookings</span><strong id="stat-bookings">Loading...</strong></div>
        <div class="info-card"><span>Teams tracked</span><strong id="stat-teams">Loading...</strong></div>
    </div>
    <div class="grid-2">
        <section class="card">
            <h2>Book a court</h2>
            <form id="booking-form" class="form-card ajax-form" action="/bookings" method="post">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken) ?>">
                <label>Court
                    <select id="court-select" name="court_id" required></select>
                </label>
                <label>Time slot
                    <select id="timeslot-select" name="time_slot_id" required></select>
                </label>
                <label>Date
                    <input type="date" name="booking_date" required>
                </label>
                <label>Amount
                    <input type="number" name="amount" step="0.01" value="150.00" required>
                </label>
                <label>Payment reference
                    <input type="text" name="payment_reference" placeholder="Offline123">
                </label>
                <label>Notes
                    <textarea name="notes" rows="3" placeholder="Optional notes"></textarea>
                </label>
                <button type="submit" class="button">Submit booking request</button>
            </form>
        </section>
        <section class="card" id="courts-panel">
            <h2>Available courts</h2>
            <div id="courts-list" class="table-scroll"></div>
        </section>
    </div>
    <section class="card" id="history-panel">
        <h2>Booking history</h2>
        <div id="booking-history" class="table-scroll"></div>
    </section>
    <div class="grid-2">
        <section class="card" id="teams-panel">
            <h2>Teams</h2>
            <div id="teams-list"></div>
        </section>
        <section class="card" id="rankings-panel">
            <h2>Rankings</h2>
            <form id="rankings-form" class="inline-form">
                <label>Season ID
                    <input type="number" name="season_id" value="1" min="1" required>
                </label>
                <label>Group ID
                    <input type="number" name="group_id" value="1" min="1" required>
                </label>
                <button type="submit" class="button secondary">Load ranking</button>
            </form>
            <div id="rankings-results" class="table-scroll"></div>
        </section>
    </div>
</section>

<script>
    async function renderCourts() {
        const response = await requestJson('/courts');
        const courts = response.courts || [];
        const slots = response.time_slots || [];
        const courtSelect = document.getElementById('court-select');
        const timeslotSelect = document.getElementById('timeslot-select');
        courtSelect.innerHTML = '';
        timeslotSelect.innerHTML = '';

        courtSelect.appendChild(createOption('', 'Choose court'));
        courts.forEach(court => {
            courtSelect.appendChild(createOption(court.id, `${court.name} — ${court.location}`));
        });
        slots.forEach(slot => {
            timeslotSelect.appendChild(createOption(slot.id, `${slot.start_time} - ${slot.end_time} (${slot.price} AED)`));
        });

        document.getElementById('stat-courts').textContent = courts.length;
        document.getElementById('courts-list').innerHTML = buildTableHtml(courts, ['name', 'location', 'capacity', 'is_active'], {
            name: 'Court',
            location: 'Location',
            capacity: 'Capacity',
            is_active: 'Active'
        }, value => value ? 'Yes' : 'No');
    }

    async function renderHistory() {
        const response = await requestJson('/bookings/history');
        const bookings = response.bookings || [];
        document.getElementById('stat-bookings').textContent = bookings.length;
        document.getElementById('booking-history').innerHTML = buildTableHtml(bookings, ['booking_date', 'court_id', 'time_slot_id', 'status_id', 'payment_reference'], {
            booking_date: 'Date',
            court_id: 'Court ID',
            time_slot_id: 'Slot ID',
            status_id: 'Status',
            payment_reference: 'Reference'
        });
    }

    async function renderTeams() {
        const response = await requestJson('/teams');
        const teams = response.teams || [];
        document.getElementById('stat-teams').textContent = teams.length;
        document.getElementById('teams-list').innerHTML = buildTableHtml(teams, ['name', 'group_id', 'season_id'], {
            name: 'Team',
            group_id: 'Group',
            season_id: 'Season'
        });
    }

    async function renderRankings(seasonId, groupId) {
        const response = await requestJson(`/rankings?season_id=${seasonId}&group_id=${groupId}`);
        const rows = response.rankings || [];
        document.getElementById('rankings-results').innerHTML = buildTableHtml(rows, ['position', 'team_name', 'played', 'points', 'goal_difference'], {
            position: 'Pos',
            team_name: 'Team',
            played: 'Played',
            points: 'Points',
            goal_difference: 'GD'
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderCourts();
        renderHistory();
        renderTeams();

        document.getElementById('refresh-all').addEventListener('click', async () => {
            await renderCourts();
            await renderHistory();
            await renderTeams();
            showToast('Refreshed all data.');
        });

        document.getElementById('booking-form').addEventListener('submit', async event => {
            event.preventDefault();
            await submitForm(event.target, {successMessage: 'Booking request submitted.'});
        });

        document.getElementById('rankings-form').addEventListener('submit', async event => {
            event.preventDefault();
            const formData = new FormData(event.target);
            await renderRankings(formData.get('season_id'), formData.get('group_id'));
        });
    });
</script>
