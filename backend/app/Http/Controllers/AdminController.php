<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Lister tous les rendez-vous
    public function getAllAppointments()
    {
        $appointments = Appointment::with('user')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        return response()->json($appointments);
    }

    // Changer le statut d'un rendez-vous
    public function updateAppointmentStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $appointment = Appointment::findOrFail($id);
        $appointment->update([
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Statut mis à jour avec succès',
            'appointment' => $appointment->load('user'),
        ]);
    }

    // Lister tous les utilisateurs
    public function getAllUsers()
    {
        $users = User::withCount('appointments')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($users);
    }

    // Supprimer un utilisateur
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // Empêcher de supprimer le dernier admin
        if ($user->isAdmin() && User::where('role', 'admin')->count() === 1) {
            return response()->json([
                'message' => 'Impossible de supprimer le dernier administrateur'
            ], 400);
        }

        $user->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé avec succès'
        ]);
    }
}