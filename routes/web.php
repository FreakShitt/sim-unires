<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Mahasiswa\MahasiswaController;
use App\Http\Controllers\Master\CourseController;
use App\Http\Controllers\Master\DosenController;
use App\Http\Controllers\Master\KelasController;
use App\Http\Controllers\Master\MasterController;
use App\Http\Controllers\Master\PembinaController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Program\KegiatanController;
use App\Http\Controllers\Program\KlasikalController;
use App\Http\Controllers\Program\KlasikalGradeController;
use App\Http\Controllers\Program\MentoringController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

        Route::prefix('master')->group(function () {
            Route::get('get-thajaran-term', [MasterController::class, 'getThajaranTerm'])->name('master.get-thajaran-term');
            Route::get('get-gender', [MasterController::class, 'getGender'])->name('master.get-gender');
            Route::get('get-course', [MasterController::class, 'getCourse'])->name('master.get-course');
            Route::get('get-kelas', [MasterController::class, 'getKelas'])->name('master.get-kelas');
            Route::get('get-angkatan', [MasterController::class, 'getAngkatan'])->name('master.get-angkatan');
            Route::get('get-dosen', [MasterController::class, 'getDosen'])->name('master.get-dosen');
            Route::get('get-course-offered', [MasterController::class, 'getCourseOffered'])->name('master.get-course-offered');
            Route::get('gedung', [MasterController::class, 'getGedung'])->name('master.gedung');
            Route::get('lantai', [MasterController::class, 'getLantai'])->name('master.lantai');
            Route::get('usroh', [MasterController::class, 'getUsroh'])->name('master.usroh');
            Route::get('type-dosen', [MasterController::class, 'typeDosen'])->name('master.type-dosen');
            Route::get('getPembinaan', [MasterController::class, 'getPembinaan'])->name('master.getPembinaan');
            Route::get('getPresensiBy', [MasterController::class, 'getPresensiBy'])->name('master.getPresensiBy');
            Route::get('getResident', [MasterController::class, 'getResident'])->name('master.getResident');
            Route::get('getTypeResident', [MasterController::class, 'getTypeResident'])->name('master.getTypeResident');
            Route::get('getKegiatan', [MasterController::class, 'getKegiatan'])->name('master.getKegiatan');
            Route::get('getPembina', [MasterController::class, 'getResidentRoleNim'])->name('master.getPembina');
            Route::get('getDosenNew', [MasterController::class, 'getDosenNew'])->name('master.getDosenNew');

            Route::prefix('dashboard-data')->group(function () {
                Route::get('/data-resident', [DashboardController::class, 'dataResident'])->name('data.resident');
                Route::get('/data-monitoring', [DashboardController::class, 'getDataMonitoring'])->name('data.monitoring');
                Route::get('/data-fakultas', [DashboardController::class, 'getDataFakultas'])->name('data.fakultas');
                Route::get('/data-kaderisasi', [DashboardController::class, 'getDataKaderisasi'])->name('data.kaderisasi');
                Route::get('/data-klasikal', [DashboardController::class, 'getDataKlasikal'])->name('data.klasikal');
                Route::get('/getDataTableKlasikal', [DashboardController::class, 'getDataTableKlasikal'])->name('data.klasikal.table');
                Route::get('/analisis-kehadiran', [DashboardController::class, 'getAnalisisKehadiran'])->name('data.analisis.kehadiran');
                Route::get('/analisis-nilai', [DashboardController::class, 'getAnalisisNilai'])->name('data.analisis.nilai');
                Route::get('/capaian-mentoring', [DashboardController::class, 'getCapaianMentoring'])->name('data.capaian.mentoring');
                Route::get('/detail-kehadiran', [DashboardController::class, 'getDetailKehadiranMahasiswa'])->name('data.detail.kehadiran');
            });

            Route::prefix('users')->group(function () {
                Route::get('/', [UserController::class, 'index'])->name('master.user');
                Route::get('/data', [UserController::class, 'getData'])->name('master.user.data');
                Route::get('/data-staff', [UserController::class, 'getDataStaff'])->name('master.user.data-staff');
                Route::get('/data-role', [UserController::class, 'getRoleUser'])->name('master.user.data-role');

                Route::post('/store', [UserController::class, 'storeData'])->name('master.user.store');
                Route::post('/delete', [UserController::class, 'deleteData'])->name('master.user.delete');
            });

            Route::prefix('course')->group(function () {
                Route::get('/', [CourseController::class, 'pageCourse'])->name('master.course');
                Route::get('/data', [CourseController::class, 'pageMstrCourse'])->name('master.course-mstr.data');
                Route::post('/store', [CourseController::class, 'storeMstrCourse'])->name('master.course-mstr.store');
                Route::post('/update', [CourseController::class, 'updateMstrCourse'])->name('master.course-mstr.update');
                Route::post('/delete', [CourseController::class, 'deleteMstrCourse'])->name('master.course-mstr.delete');
            });

            Route::prefix('course-offered')->group(function () {
                Route::get('/', [CourseController::class, 'index'])->name('master.course-offered');
                Route::get('/data', [CourseController::class, 'getDataCourse'])->name('master.course.data');
                Route::get('/data-course', [CourseController::class, 'getDataCourse'])->name('master.course.data-course');
                Route::post('/store', [CourseController::class, 'createDataCourse'])->name('master.course.store');
                Route::post('/update', [CourseController::class, 'updateDataCourse'])->name('master.course.update');
                Route::post('/delete', [CourseController::class, 'deleteDataCourse'])->name('master.course.delete');
            });

            Route::prefix('kelas')->group(function () {
                Route::get('/', [KelasController::class, 'index'])->name('master.kelas');
                Route::get('/data', [KelasController::class, 'getDataKelas'])->name('master.kelas.data');
                Route::post('/store', [KelasController::class, 'storeKelas'])->name('master.kelas.store');
                Route::post('/update', [KelasController::class, 'updateKelas'])->name('master.kelas.update');
                Route::post('/delete', [KelasController::class, 'deleteKelas'])->name('master.kelas.delete');
                Route::prefix('usroh')->group(function () {
                    Route::get('/data', [KelasController::class, 'getDataUsroh'])->name('master.kelas.usroh.data');
                    Route::post('/store', [KelasController::class, 'storeUsroh'])->name('master.kelas.usroh.store');
                    Route::post('/update', [KelasController::class, 'updateUsroh'])->name('master.kelas.usroh.update');
                    Route::post('/delete', [KelasController::class, 'deleteUsroh'])->name('master.kelas.usroh.delete');
                });
            });

            Route::prefix('dosen')->group(function () {
                Route::get('/', [DosenController::class, 'index'])->name('master.dosen');
                Route::get('/data', [DosenController::class, 'getDataDosen'])->name('master.dosen.data');
                Route::post('/store', [DosenController::class, 'storeDosen'])->name('master.dosen.store');
                Route::post('/update', [DosenController::class, 'updateDosen'])->name('master.dosen.update');
                Route::post('/delete', [DosenController::class, 'deleteDosen'])->name('master.dosen.delete');

                Route::get('/syncdosenall', [DosenController::class, 'syncDosen'])->name('master.dosen.syncdosen');
                Route::get('/enrollDosen', [DosenController::class, 'enrollDosen'])->name('master.dosen.enrollDosen');
            });

            Route::prefix('course-dosen')->group(function () {
                Route::get('/', [DosenController::class, 'indexCourseDosen'])->name('master.course-dosen');
                Route::get('/data', [DosenController::class, 'getDataCourseDosen'])->name('master.course-dosen.data');
                Route::post('/store', [DosenController::class, 'storeCourseDosen'])->name('master.course-dosen.store');
                Route::post('/delete', [DosenController::class, 'deleteCourseDosen'])->name('master.course-dosen.delete');
            });



            Route::prefix('pembinaan')->group(function () {
                Route::get('/', [PembinaController::class, 'index'])->name('master.pembinaan');
                Route::get('/data', [PembinaController::class, 'getResidentRole'])->name('master.pembinaan.data');
                Route::get('/syncMahasiswa1', [PembinaController::class, 'syncMahasiswa1'])->name('master.pembinaan.syncMahasiswa1');
            });

            Route::prefix('pembinaan-course')->group(function () {
                Route::get('/', [PembinaController::class, 'pagePembinaCourse'])->name('master.pembinaan-course');
                Route::get('/data', [PembinaController::class, 'getDataCoursePembina'])->name('master.pembinaan-course.data');
                Route::post('/storeCoursePembina', [PembinaController::class, 'storeCoursePembina'])->name('master.pembinaan-course.storeCoursePembina');
                Route::get('/enrollPembinaan', [PembinaController::class, 'enrollPembina'])->name('master.dosen.enrollPembinaan');
                Route::post('/deletePembinaan', [PembinaController::class, 'deletePembina'])->name('master.dosen.deletePembinaan');
            });
        });

        Route::prefix('resident')->group(function () {
            Route::get('/page', [MahasiswaController::class, 'index'])->name('resident.mahasiswa');
            Route::get('/data', [MahasiswaController::class, 'getDataMahasiswa'])->name('resident.mahasiswa.data');
            Route::post('/update', [MahasiswaController::class, 'UpdateDataMahasiswa'])->name('resident.mahasiswa.update');
            Route::get('/syncmahasiswaall', [MahasiswaController::class, 'syncMahasiswaAll'])->name('resident.mahasiswa.syncmahasiswaall');
            Route::get('/syncmahasiswa1', [MahasiswaController::class, 'syncMahasiswa1'])->name('resident.mahasiswa.syncmahasiswa1');
            Route::get('/check-sync-status', [MahasiswaController::class, 'checkSyncStatus'])->name('resident.mahasiswa.checksyncstatus');

            Route::get('/getPageMahasiswaOffered', [MahasiswaController::class, 'getPageMahasiswaOffered'])->name('resident.mahasiswa.getPageMahasiswaOffered');
            Route::get('/ringkasanOffered', [MahasiswaController::class, 'ringkasanOffered'])->name('resident.mahasiswa.ringkasanOffered');
            Route::get('/detailOffered', [MahasiswaController::class, 'detailOffered'])->name('resident.mahasiswa.detailOffered');

            Route::get('/getPageMahasiswaKaderisasi', [MahasiswaController::class, 'getPageMahasiswaKaderisasi'])->name('resident.mahasiswa.getPageMahasiswaKaderisasi');
            Route::get('/ringkasanKaderisasiResident', [MahasiswaController::class, 'ringkasanKaderisasiResident'])->name('resident.mahasiswa.ringkasanKaderisasiResident');
            Route::get('/detailKaderisasiResident', [MahasiswaController::class, 'detailKaderisasiResident'])->name('resident.mahasiswa.detailKaderisasiResident');
        });

        Route::prefix('program')->group(function () {
            Route::prefix('klasikal')->group(function () {
                Route::get('/page', [KlasikalController::class, 'pageCourseEnroll'])->name('program.klasikal');
                Route::get('/data', [KlasikalController::class, 'getDataCourseEnrroll'])->name('program.klasikal.data');
                Route::get('/data-resident', [KlasikalController::class, 'getDataResidentCourse'])->name('program.klasikal.data-resident');
                Route::post('/update-shortname', [KlasikalController::class, 'updateShortname'])->name('program.klasikal.update-shortname');
                Route::get('/enroll-mahasiswa', [KlasikalController::class, 'enrollMahasiswa'])->name('program.klasikal.enroll-mahasiswa');

                Route::get('/course-presence', [KlasikalController::class, 'getCoursePresence'])->name('program.klasikal.course-presence');
                Route::get('/data-course-presence', [KlasikalController::class, 'getDataCoursePresence'])->name('program.klasikal.data-course-presence');
                Route::get('/data-course-presence-mahasiswa', [KlasikalController::class, 'getDataCoursePresenceMahasiswa'])->name('program.klasikal.data-course-presence-mahasiswa');
                Route::get('/syncgetofferedcoursepresence', [KlasikalController::class, 'syncgetofferedcoursepresence'])->name('program.klasikal.syncgetofferedcoursepresence');
                Route::get('/getofferedcoursepresence', [KlasikalController::class, 'getofferedcoursepresence'])->name('program.klasikal.getofferedcoursepresence');
                Route::get('/syncpertemuandetail', [KlasikalController::class, 'syncpertemuandetail'])->name('program.klasikal.syncpertemuandetail');
                Route::get('/getofferedcoursepresencedetail', [KlasikalController::class, 'getofferedcoursepresencedetail'])->name('program.klasikal.getofferedcoursepresencedetail');

                Route::get('/course-grade', [KlasikalGradeController::class, 'index'])->name('program.klasikal.course-grade');
                Route::get('/data-course-grade', [KlasikalGradeController::class, 'getDataCourseGrade'])->name('program.klasikal.data-course-grade');
                Route::get('/data-resident-grade-course', [KlasikalGradeController::class, 'getDataResidentGradeCourse'])->name('program.klasikal.data-resident-grade-course');
                Route::get('/syncofferedcoursestudentnilai', [KlasikalGradeController::class, 'syncofferedcoursestudentnilai'])->name('program.klasikal.syncofferedcoursestudentnilai');
            });

            Route::prefix('mentoring')->group(function () {
                Route::get('/page', [MentoringController::class, 'index'])->name('program.mentoring');
                Route::post('/createMentoring', [MentoringController::class, 'createMentoring'])->name('program.mentoring.createMentoring');
                Route::get('/dataMentoring', [MentoringController::class, 'getDataMentoring'])->name('program.mentoring.dataMentoring');
                Route::post('/updateMentoring', [MentoringController::class, 'updateMentoring'])->name('program.mentoring.updateMentoring');
                Route::post('/deleteMentoring', [MentoringController::class, 'deleteMentoring'])->name('program.mentoring.deleteMentoring');

                Route::get('/getDetailMentoring', [MentoringController::class, 'getDetailMentoring'])->name('program.mentoring.getDetailMentoring');
                Route::post('/updateDetailMentoring', [MentoringController::class, 'updateDetailMentoring'])->name('program.mentoring.updateDetailMentoring');

                Route::get('/pageUserMentoring', [MentoringController::class, 'pageUserMentoring'])->name('program.mentoring.pageUserMentoring');
                Route::get('/getDataUserMentoring', [MentoringController::class, 'getDataUserMentoring'])->name('program.mentoring.getDataUserMentoring');
                Route::post('/saveKehadiran', [MentoringController::class, 'saveKehadiran'])->name('program.mentoring.saveKehadiran');
            });

            Route::prefix('kegiatan')->group(function () {
                Route::get('/page', [KegiatanController::class, 'index'])->name('program.kegiatan');
                Route::post('/createKegiatan', [KegiatanController::class, 'createSoftkill'])->name('program.kegiatan.createKegiatan');
                Route::get('/dataKegiatan', [KegiatanController::class, 'getDataSoftskill'])->name('program.kegiatan.dataKegiatan');
                Route::post('/updateKegiatan', [KegiatanController::class, 'updateSoftkill'])->name('program.kegiatan.updateKegiatan');
                Route::post('/deleteKegiatan', [KegiatanController::class, 'destroy'])->name('program.kegiatan.deleteKegiatan');

                Route::get('/dataKegiatanSesi', [KegiatanController::class, 'getDataSoftskill_Sesi'])->name('program.kegiatan.dataKegiatanSesi');
                Route::post('/createKegiatanSesi', [KegiatanController::class, 'storeSesi'])->name('program.kegiatan.createKegiatanSesi');
                Route::post('/updateKegiatanSesi', [KegiatanController::class, 'updateSesi'])->name('program.kegiatan.updateKegiatanSesi');
                Route::post('/deleteKegiatanSesi', [KegiatanController::class, 'destroySesi'])->name('program.kegiatan.deleteKegiatanSesi');

                Route::get('/getDataPanitiaSoftSkill', [KegiatanController::class, 'getDataPanitiaSoftSkill'])->name('program.kegiatan.getDataPanitiaSoftSkill');
                Route::post('/createdPanitiaSoftSkill', [KegiatanController::class, 'createdPanitiaSoftSkill'])->name('program.kegiatan.createdPanitiaSoftSkill');
                Route::post('/deletePanitiaSoftSkill', [KegiatanController::class, 'deletePanitiaSoftSkill'])->name('program.kegiatan.deletePanitiaSoftSkill');

                Route::get('/pageUserMentoringKegiatan', [KegiatanController::class, 'pageUserMentoringKegiatan'])->name('program.kegiatan.pageUserMentoringKegiatan');
                Route::get('/getDataUserSoftSkill', [KegiatanController::class, 'getDataUserSoftSkill'])->name('program.kegiatan.getDataUserSoftSkill');
                Route::post('/saveKehadiranSoftskill', [KegiatanController::class, 'saveKehadiranSoftskill'])->name('program.kegiatan.saveKehadiranSoftskill');
            });
        });
    });
});

Route::get('/', function () {
    if (session()->has('user_data') && session('user_data.is_logged_in')) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});
