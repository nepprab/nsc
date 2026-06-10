<?php

namespace App\Controllers;

use App\Models\Court;
use App\Models\TimeSlot;
use App\Services\AuditLogService;

class CourtController
{
    public function listCourts(): void
    {
        $courts = (new Court())->all();
        jsonResponse(['courts' => $courts]);
    }

    public function createCourt(): void
    {
        $data = [
            'name' => input('name'),
            'location' => input('location'),
            'description' => input('description', ''),
            'capacity' => (int)input('capacity', 10),
            'is_active' => input('is_active', '1') === '1' ? 1 : 0,
        ];

        if (!$data['name']) {
            abort('Court name is required.', 422);
        }

        $courtId = (new Court())->create($data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'court_created', 'court', $courtId, null, $data);
        jsonResponse(['message' => 'Court created.', 'court_id' => $courtId]);
    }

    public function updateCourt(int $id): void
    {
        $courtModel = new Court();
        $court = $courtModel->find($id);
        if (!$court) {
            abort('Court not found.', 404);
        }

        $data = [
            'name' => input('name', $court['name']),
            'location' => input('location', $court['location']),
            'description' => input('description', $court['description']),
            'capacity' => (int)input('capacity', $court['capacity']),
            'is_active' => input('is_active', (string)$court['is_active']) === '1' ? 1 : 0,
        ];

        $courtModel->update($id, $data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'court_updated', 'court', $id, $court, $data);
        jsonResponse(['message' => 'Court updated.']);
    }

    public function deleteCourt(int $id): void
    {
        $courtModel = new Court();
        $court = $courtModel->find($id);
        if (!$court) {
            abort('Court not found.', 404);
        }

        $courtModel->delete($id);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'court_deleted', 'court', $id, $court, null);
        jsonResponse(['message' => 'Court deleted.']);
    }

    public function listTimeSlots(): void
    {
        $slots = (new TimeSlot())->all();
        jsonResponse(['time_slots' => $slots]);
    }

    public function createTimeSlot(): void
    {
        $data = [
            'court_id' => (int)input('court_id'),
            'start_time' => input('start_time'),
            'end_time' => input('end_time'),
            'price' => (float)input('price', 0),
            'is_active' => input('is_active', '1') === '1' ? 1 : 0,
        ];

        if ($data['court_id'] <= 0 || !$data['start_time'] || !$data['end_time']) {
            abort('court_id, start_time, and end_time are required.', 422);
        }

        $slotId = (new TimeSlot())->create($data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'timeslot_created', 'time_slot', $slotId, null, $data);
        jsonResponse(['message' => 'Time slot created.', 'time_slot_id' => $slotId]);
    }

    public function updateTimeSlot(int $id): void
    {
        $slotModel = new TimeSlot();
        $slot = $slotModel->find($id);
        if (!$slot) {
            abort('Time slot not found.', 404);
        }

        $data = [
            'court_id' => (int)input('court_id', $slot['court_id']),
            'start_time' => input('start_time', $slot['start_time']),
            'end_time' => input('end_time', $slot['end_time']),
            'price' => (float)input('price', (string)$slot['price']),
            'is_active' => input('is_active', (string)$slot['is_active']) === '1' ? 1 : 0,
        ];

        $slotModel->update($id, $data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'timeslot_updated', 'time_slot', $id, $slot, $data);
        jsonResponse(['message' => 'Time slot updated.']);
    }

    public function deleteTimeSlot(int $id): void
    {
        $slotModel = new TimeSlot();
        $slot = $slotModel->find($id);
        if (!$slot) {
            abort('Time slot not found.', 404);
        }

        $slotModel->delete($id);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'timeslot_deleted', 'time_slot', $id, $slot, null);
        jsonResponse(['message' => 'Time slot deleted.']);
    }
}
