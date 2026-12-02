<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);

// Public Campus Portal (#28-#32: Identitas, Tentang Kampus, Informasi Kampus, Hubungi Kami)
$routes->get('/', 'Home::index');
$routes->post('contact', 'Home::submitContact');

// Authentication & Settings (#02)
$routes->get('login', 'Auth\AuthController::loginForm');
$routes->post('login', 'Auth\AuthController::login');
$routes->post('logout', 'Auth\AuthController::logout', ['filter' => 'auth']);

$accountFilters = ['auth', 'role:admin,dosen,mahasiswa'];
$routes->get('settings', 'Settings::index', ['filter' => $accountFilters]);
$routes->post('settings/profile', 'Settings::updateProfile', ['filter' => $accountFilters]);
$routes->post('settings/password', 'Settings::updatePassword', ['filter' => $accountFilters]);

// Admin SIAKAD (#03-#14, #19, #23-#32)
$adminFilters = ['auth', 'role:admin'];
$routes->group('admin', ['filter' => $adminFilters], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Jurusan (#04-#05)
    $routes->get('departments', 'Admin\Departments::index');
    $routes->get('departments/new', 'Admin\Departments::createForm');
    $routes->post('departments', 'Admin\Departments::store');
    $routes->get('departments/(:num)/edit', 'Admin\Departments::edit/$1');
    $routes->post('departments/(:num)', 'Admin\Departments::update/$1');
    $routes->post('departments/(:num)/status', 'Admin\Departments::setStatus/$1');

    // Program Studi (#06-#07)
    $routes->get('study-programs', 'Admin\StudyPrograms::index');
    $routes->get('study-programs/new', 'Admin\StudyPrograms::createForm');
    $routes->post('study-programs', 'Admin\StudyPrograms::store');
    $routes->get('study-programs/(:num)/edit', 'Admin\StudyPrograms::edit/$1');
    $routes->post('study-programs/(:num)', 'Admin\StudyPrograms::update/$1');
    $routes->post('study-programs/(:num)/status', 'Admin\StudyPrograms::setStatus/$1');

    // Tahun Akademik (#13-#14)
    $routes->get('academic-periods', 'Admin\AcademicPeriods::index');
    $routes->get('academic-periods/new', 'Admin\AcademicPeriods::createForm');
    $routes->post('academic-periods', 'Admin\AcademicPeriods::store');
    $routes->get('academic-periods/(:num)/edit', 'Admin\AcademicPeriods::edit/$1');
    $routes->post('academic-periods/(:num)', 'Admin\AcademicPeriods::update/$1');
    $routes->post('academic-periods/(:num)/status', 'Admin\AcademicPeriods::setStatus/$1');

    // Mata Kuliah (#08-#09)
    $routes->get('courses', 'Admin\Courses::index');
    $routes->get('courses/new', 'Admin\Courses::createForm');
    $routes->post('courses', 'Admin\Courses::store');
    $routes->get('courses/(:num)/edit', 'Admin\Courses::edit/$1');
    $routes->post('courses/(:num)', 'Admin\Courses::update/$1');
    $routes->post('courses/(:num)/status', 'Admin\Courses::setStatus/$1');

    // Mahasiswa (#10-#12)
    $routes->get('students', 'Admin\Students::index');
    $routes->get('students/new', 'Admin\Students::createForm');
    $routes->post('students', 'Admin\Students::store');
    $routes->get('students/(:num)', 'Admin\Students::show/$1');
    $routes->get('students/(:num)/edit', 'Admin\Students::edit/$1');
    $routes->post('students/(:num)', 'Admin\Students::update/$1');
    $routes->post('students/(:num)/status', 'Admin\Students::setStatus/$1');

    // Dosen (#25)
    $routes->get('lecturers', 'Admin\Lecturers::index');
    $routes->get('lecturers/new', 'Admin\Lecturers::createForm');
    $routes->post('lecturers', 'Admin\Lecturers::store');
    $routes->get('lecturers/(:num)', 'Admin\Lecturers::show/$1');
    $routes->get('lecturers/(:num)/edit', 'Admin\Lecturers::edit/$1');
    $routes->post('lecturers/(:num)', 'Admin\Lecturers::update/$1');
    $routes->post('lecturers/(:num)/status', 'Admin\Lecturers::setStatus/$1');

    // Kelas, Penugasan Dosen & Wali
    $routes->get('classes', 'Admin\Classes::index');
    $routes->get('classes/new', 'Admin\Classes::createForm');
    $routes->post('classes', 'Admin\Classes::store');
    $routes->get('classes/(:num)', 'Admin\Classes::show/$1');
    $routes->get('classes/(:num)/edit', 'Admin\Classes::edit/$1');
    $routes->post('classes/(:num)', 'Admin\Classes::update/$1');
    $routes->post('classes/(:num)/status', 'Admin\Classes::setStatus/$1');

    $routes->get('class-lecturers', 'Admin\ClassLecturers::index');
    $routes->get('class-lecturers/new', 'Admin\ClassLecturers::createForm');
    $routes->post('class-lecturers', 'Admin\ClassLecturers::store');
    $routes->post('class-lecturers/(:num)/status', 'Admin\ClassLecturers::setStatus/$1');

    $routes->get('advisors', 'Admin\Advisors::index');
    $routes->get('advisors/new', 'Admin\Advisors::createForm');
    $routes->post('advisors', 'Admin\Advisors::store');
    $routes->post('advisors/(:num)/status', 'Admin\Advisors::setStatus/$1');

    // KRS, Nilai, KHS (#19) & Transkrip (#23-#24)
    $routes->get('krs', 'Admin\Krs::index');
    $routes->get('krs/(:num)', 'Admin\Krs::show/$1');
    $routes->get('grades', 'Admin\Grades::index');
    $routes->post('grades/(:num)/finalize', 'Admin\Grades::finalize/$1');
    $routes->get('khs', 'Admin\AcademicReports::khs');
    $routes->get('transcripts', 'Admin\AcademicReports::transcript');

    // Manajemen Users (#26-#27)
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/new', 'Admin\Users::createForm');
    $routes->post('users', 'Admin\Users::store');
    $routes->get('users/(:num)/edit', 'Admin\Users::edit/$1');
    $routes->post('users/(:num)', 'Admin\Users::update/$1');
    $routes->post('users/(:num)/status', 'Admin\Users::setStatus/$1');

    // Portal Kampus (#28-#32: Identitas, Tentang Kampus, Informasi Kampus, Hubungi Kami)
    $routes->get('campus-identity', 'Admin\CampusProfile::identity');
    $routes->post('campus-identity', 'Admin\CampusProfile::saveIdentity');
    $routes->get('campus-about', 'Admin\CampusProfile::about');
    $routes->post('campus-about', 'Admin\CampusProfile::saveAbout');

    $routes->get('campus-info', 'Admin\CampusInfo::index');
    $routes->get('campus-info/new', 'Admin\CampusInfo::createForm');
    $routes->post('campus-info', 'Admin\CampusInfo::store');
    $routes->get('campus-info/(:num)/edit', 'Admin\CampusInfo::edit/$1');
    $routes->post('campus-info/(:num)', 'Admin\CampusInfo::update/$1');
    $routes->post('campus-info/(:num)/delete', 'Admin\CampusInfo::delete/$1');

    $routes->get('contact-messages', 'Admin\ContactMessages::index');
    $routes->post('contact-messages/(:num)/status', 'Admin\ContactMessages::setStatus/$1');
    $routes->post('contact-messages/(:num)/delete', 'Admin\ContactMessages::delete/$1');
});

// Dosen Portal (#15-#18, #20-#22)
$dosenFilters = ['auth', 'role:dosen'];
$routes->group('dosen', ['filter' => $dosenFilters], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Dosen\Dashboard::index');
    $routes->get('advisees', 'Dosen\Advising::advisees');
    $routes->get('krs', 'Dosen\Advising::pendingKrs');
    $routes->get('krs/(:num)', 'Dosen\Advising::showKrs/$1');
    $routes->post('krs/(:num)/review', 'Dosen\Advising::review/$1');
    $routes->get('classes', 'Dosen\Grades::classes');
    $routes->get('grades', 'Dosen\Grades::index');
    $routes->get('grades/classes/(:num)', 'Dosen\Grades::showClass/$1');
    $routes->post('grades/items/(:num)', 'Dosen\Grades::save/$1');
});

// Mahasiswa Portal (#15-#19, #23-#24)
$mahasiswaFilters = ['auth', 'role:mahasiswa'];
$routes->group('mahasiswa', ['filter' => $mahasiswaFilters], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Mahasiswa\Dashboard::index');
    $routes->get('krs', 'Mahasiswa\Krs::index');
    $routes->post('krs', 'Mahasiswa\Krs::store');
    $routes->get('krs/(:num)', 'Mahasiswa\Krs::show/$1');
    $routes->post('krs/(:num)/items', 'Mahasiswa\Krs::addItem/$1');
    $routes->post('krs/(:num)/items/(:num)/remove', 'Mahasiswa\Krs::removeItem/$1/$2');
    $routes->post('krs/(:num)/submit', 'Mahasiswa\Krs::submit/$1');
    $routes->get('khs', 'Mahasiswa\Results::khs');
    $routes->get('transcript', 'Mahasiswa\Results::transcript');
});
