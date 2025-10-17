<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Pdf\Facades\Pdf;

class ExampleController extends Controller
{
    /**
     * Example method demonstrating camelCase naming conventions
     */
    public function getUserData(Request $request)
    {
        $userId = $request->input('userId');
        $isActive = $request->boolean('isActive');
        $createdAt = now();
        
        // Example of camelCase variable usage
        $userProfile = [
            'userName' => 'John Doe',
            'userEmail' => 'john@example.com',
            'isVerified' => true,
            'lastLoginAt' => now()->subDays(1),
        ];
        
        return response()->json([
            'success' => true,
            'userData' => $userProfile,
            'message' => 'Data retrieved successfully'
        ]);
    }
    
    /**
     * Example method for Excel export with camelCase
     */
    public function exportUserData()
    {
        $userData = collect([
            ['userName' => 'John Doe', 'userEmail' => 'john@example.com'],
            ['userName' => 'Jane Smith', 'userEmail' => 'jane@example.com'],
        ]);
        
        return Excel::download($userData, 'users.xlsx');
    }
    
    /**
     * Example method for PDF generation with camelCase
     */
    public function generateUserReport()
    {
        $reportData = [
            'reportTitle' => 'User Report',
            'generatedAt' => now(),
            'totalUsers' => 100,
        ];
        
        $pdf = Pdf::loadView('reports.user-report', $reportData);
        return $pdf->download('user-report.pdf');
    }
    
    /**
     * Example method for media upload with camelCase
     */
    public function uploadUserAvatar(Request $request)
    {
        $user = auth()->user();
        $file = $request->file('avatarFile');
        
        if ($file) {
            $user->addMediaFromRequest('avatarFile')
                ->toMediaCollection('avatars');
                
            return response()->json([
                'success' => true,
                'message' => 'Avatar uploaded successfully'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'No file provided'
        ], 400);
    }
}
