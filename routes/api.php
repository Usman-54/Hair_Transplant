
<?php

use Illuminate\Support\Facades\Route;

// ============================================================
// AUTHENTICATION CONTROLLERS
// ============================================================

use App\Http\Controllers\Api\AuthController;

// ============================================================
// PUBLIC WEBSITE CONTROLLERS
// ============================================================

use App\Http\Controllers\Api\BlogPostController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PatientResultController;
use App\Http\Controllers\Api\PatientReviewController;
use App\Http\Controllers\Api\HairAnalysisController;
use App\Http\Controllers\Api\TravelInformationController;
use App\Http\Controllers\Api\FrequentlyAskedQuestionController;

// ============================================================
// PATIENT PORTAL CONTROLLERS
// ============================================================

use App\Http\Controllers\Api\PatientProfileController;
use App\Http\Controllers\Api\PatientTreatmentPlanController;
use App\Http\Controllers\Api\PatientAppointmentController;
use App\Http\Controllers\Api\PatientProgressPhotoController;
use App\Http\Controllers\Api\PatientAftercareController;
use App\Http\Controllers\Api\PatientDocumentController;
use App\Http\Controllers\Api\PatientContactController;

// ============================================================
// ADMIN PANEL CONTROLLERS
// ============================================================

use App\Http\Controllers\Api\Admin\AdminDashboardController;
use App\Http\Controllers\Api\Admin\AdminPatientController;
use App\Http\Controllers\Api\Admin\AdminAppointmentController;
use App\Http\Controllers\Api\Admin\AdminContactMessageController;
use App\Http\Controllers\Api\Admin\AdminHairAnalysisController;
use App\Http\Controllers\Api\Admin\GeneralSettingController;
// ============================================================
// 1. AUTHENTICATION ROUTES
// ============================================================

// Public registration
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:5,1');

// Public login
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Get authenticated user information
Route::middleware('auth:sanctum')->get(
    '/user',
    [AuthController::class, 'user']
);

// Logout authenticated user
Route::middleware('auth:sanctum')->post(
    '/logout',
    [AuthController::class, 'logout']
);


// ============================================================
// 2. ADMIN PANEL ROUTES
// All routes require authentication and admin role.
// URL prefix: /api/admin
// ============================================================

Route::middleware(['auth:sanctum', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        // ----------------------------------------------------
        // ADMIN DASHBOARD
        // ----------------------------------------------------

        // Get admin dashboard statistics and information
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ]);

        // Website Content - Blog Posts
        Route::get('/blog-posts', [BlogPostController::class, 'adminIndex']);
        Route::post('/blog-posts', [BlogPostController::class, 'adminStore']);
        Route::put('/blog-posts/{id}', [BlogPostController::class, 'adminUpdate']);
        Route::delete('/blog-posts/{id}', [BlogPostController::class, 'adminDestroy']);

        // Website Content - FAQs
        Route::get('/faqs', [FrequentlyAskedQuestionController::class, 'adminIndex']);
        Route::post('/faqs', [FrequentlyAskedQuestionController::class, 'adminStore']);
        Route::put('/faqs/{id}', [FrequentlyAskedQuestionController::class, 'adminUpdate']);
        Route::delete('/faqs/{id}', [FrequentlyAskedQuestionController::class, 'adminDestroy']);

        // Website Content - Patient Results
        Route::get('/patient-results', [PatientResultController::class, 'adminIndex']);
        Route::post('/patient-results', [PatientResultController::class, 'adminStore']);
        Route::post('/patient-results/{id}', [PatientResultController::class, 'adminUpdate']);
        Route::delete('/patient-results/{id}', [PatientResultController::class, 'adminDestroy']);

        // Website Content - Patient Reviews
        Route::get('/patient-reviews', [PatientReviewController::class, 'adminIndex']);
        Route::put('/patient-reviews/{id}', [PatientReviewController::class, 'adminUpdate']);
        Route::delete('/patient-reviews/{id}', [PatientReviewController::class, 'adminDestroy']);

        // Website Content - Contact Settings
        Route::get('/contact-settings', [ContactController::class, 'adminSettings']);
        Route::put('/contact-settings', [ContactController::class, 'adminUpdateSettings']);
        //  General Setting --------------
        Route::get('/general-settings', [GeneralSettingController::class, 'index']);
        Route::put('/general-settings', [GeneralSettingController::class, 'update']);

        // Hair Analysis Management
        Route::get('/hair-analysis', [ AdminHairAnalysisController::class,'index']);

        Route::get('/hair-analysis/{id}', [AdminHairAnalysisController::class,'show']);

        Route::put('/hair-analysis/{id}', [AdminHairAnalysisController::class,'update']);
        // ----------------------------------------------------
        // ADMIN PATIENT MANAGEMENT
        // ----------------------------------------------------

        // Get all registered patients
        Route::get('/patients', [
            AdminPatientController::class,
            'index'
        ]);


        // ----------------------------------------------------
        // ADMIN APPOINTMENT MANAGEMENT
        // ----------------------------------------------------

        // Get all appointments
        // Supports search, date and status filters
        Route::get('/appointments', [
            AdminAppointmentController::class,
            'index'
        ]);

        // Get Hair Analysis enquiries
        // Admin can select an enquiry to create an appointment
        Route::get('/appointments/enquiries', [
            AdminAppointmentController::class,
            'enquiries'
        ]);

        // Create a new appointment
        // Can be linked to a Hair Analysis enquiry or registered patient
        Route::post('/appointments', [
            AdminAppointmentController::class,
            'store'
        ]);

        // Get details of one appointment
        Route::get('/appointments/{id}', [
            AdminAppointmentController::class,
            'show'
        ]);

        // Update appointment information
        // Includes doctor, date, time, location, notes and status
        Route::put('/appointments/{id}', [AdminAppointmentController::class,'update']);

        // Delete an appointment
        // Does not delete the patient or Hair Analysis enquiry
        Route::delete('/appointments/{id}', [AdminAppointmentController::class,'destroy']);

    });

// ============================================================
// Messages
// ============================================================

// Admin contact and patient messages.
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
        Route::get('/messages', [AdminContactMessageController::class,'index']);

        Route::get('/messages/{id}', [AdminContactMessageController::class,'show']);

        Route::put('/messages/{id}/reply', [AdminContactMessageController::class,'reply']);

        Route::put('/messages/{id}/status', [AdminContactMessageController::class,'updateStatus']);

        Route::delete('/messages/{id}', [AdminContactMessageController::class,'destroy']);

    });



// ============================================================
// 3. PUBLIC PATIENT REVIEWS
// ============================================================

// Get published patient reviews
Route::get('/reviews', [
    PatientReviewController::class,
    'index'
]);

// Submit a patient review
Route::post('/reviews', [
    PatientReviewController::class,
    'store'
])->middleware('throttle:5,1');


// ============================================================
// 4. PUBLIC PATIENT RESULTS
// ============================================================

// Get all published patient results
Route::get('/results', [
    PatientResultController::class,
    'index'
]);

// Get one patient result using its slug
Route::get('/results/{slug}', [
    PatientResultController::class,
    'show'
]);


// ============================================================
// 5. PUBLIC TRAVEL INFORMATION
// ============================================================

// Get all travel information
Route::get('/travel-information', [
    TravelInformationController::class,
    'index'
]);

// Get one travel information record
Route::get('/travel-information/{id}', [
    TravelInformationController::class,
    'show'
]);


// ============================================================
// 6. PUBLIC FREQUENTLY ASKED QUESTIONS
// ============================================================

// Get all FAQs
Route::get('/frequently-asked-questions', [
    FrequentlyAskedQuestionController::class,
    'index'
]);

// Get one FAQ
Route::get('/frequently-asked-questions/{id}', [
    FrequentlyAskedQuestionController::class,
    'show'
]);


// ============================================================
// 7. PUBLIC BLOG ROUTES
// ============================================================

// Get all blog posts
Route::get('/blog-posts', [
    BlogPostController::class,
    'index'
]);

// Get one blog post using its slug
Route::get('/blog-posts/{slug}', [
    BlogPostController::class,
    'show'
]);


// ============================================================
// 8. PUBLIC CONTACT ROUTES
// ============================================================

// Get public contact page settings
Route::get('/contact-settings', [
    ContactController::class,
    'settings'
]);

// Submit a public contact message
Route::post('/contact-messages', [
    ContactController::class,
    'store'
]);


// ============================================================
// 9. PUBLIC HAIR ANALYSIS ROUTE
// ============================================================

// Submit a Hair Analysis enquiry
// The enquiry is stored in hair_analysis_requests
Route::post('/hair-analysis', [
    HairAnalysisController::class,
    'store'
])->middleware('throttle:5,1');


// ============================================================
// 10. PATIENT PORTAL ROUTES
// All routes require authentication and patient role.
// URL prefix: /api/patient
// ============================================================

Route::middleware(['auth:sanctum', 'role:patient'])
    ->prefix('patient')
    ->group(function () {

        // ----------------------------------------------------
        // PATIENT PROFILE
        // ----------------------------------------------------

        // Get logged-in patient's profile
        Route::get('/profile', [
            PatientProfileController::class,
            'show'
        ]);

        // Update logged-in patient's profile
        Route::put('/profile', [
            PatientProfileController::class,
            'update'
        ]);


        // ----------------------------------------------------
        // PATIENT TREATMENT PLAN
        // ----------------------------------------------------

        // Get logged-in patient's treatment plan
        Route::get('/treatment-plan', [
            PatientTreatmentPlanController::class,
            'show'
        ]);


        // ----------------------------------------------------
        // PATIENT APPOINTMENTS
        // ----------------------------------------------------

        // Get appointments belonging to logged-in patient
        Route::get('/appointments', [
            PatientAppointmentController::class,
            'index'
        ]);


        // ----------------------------------------------------
        // PATIENT PROGRESS PHOTOS
        // ----------------------------------------------------

        // Get patient's progress photos
        Route::get('/progress-photos', [
            PatientProgressPhotoController::class,
            'index'
        ]);

        // Upload a progress photo
        Route::post('/progress-photos', [
            PatientProgressPhotoController::class,
            'store'
        ]);

        // View a progress photo
        Route::get('/progress-photos/{id}/image', [
            PatientProgressPhotoController::class,
            'image'
        ]);

        // Delete a progress photo
        Route::delete('/progress-photos/{id}', [
            PatientProgressPhotoController::class,
            'destroy'
        ]);


        // ----------------------------------------------------
        // PATIENT AFTERCARE
        // ----------------------------------------------------

        // Get patient's aftercare instructions
        Route::get('/aftercare', [
            PatientAftercareController::class,
            'index'
        ]);


        // ----------------------------------------------------
        // PATIENT DOCUMENTS
        // ----------------------------------------------------

        // Get patient's documents
        Route::get('/documents', [
            PatientDocumentController::class,
            'index'
        ]);

        // Download a patient document
        Route::get('/documents/{id}/download', [
            PatientDocumentController::class,
            'download'
        ]);


        // ----------------------------------------------------
        // PATIENT PRIVATE CONTACT
        // ----------------------------------------------------

        // Get patient's private contact messages
        Route::get('/contact', [
            PatientContactController::class,
            'index'
        ]);

        // Send a private message to the clinic
        Route::post('/contact', [
            PatientContactController::class,
            'store'
        ]);

    });


// ============================================================
// END OF API ROUTES
// ============================================================
