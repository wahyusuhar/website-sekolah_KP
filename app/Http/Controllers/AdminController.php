<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisionMission;
use App\Models\AcademicCalendar;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\Activity;
use App\Models\OrganizationStructure;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Website Management Statistics
        $stats = [
            'total_pages' => 12,
            'total_announcements' => 5,
            'total_gallery_images' => 48,
            'total_visitors' => 1250
        ];

        $recent_activities = [
            [
                'type' => 'content_update',
                'title' => 'Konten Diperbarui',
                'description' => 'Halaman Visi & Misi telah diperbarui',
                'time' => '2 jam yang lalu',
                'icon' => 'fas fa-edit',
                'color' => 'primary'
            ],
            [
                'type' => 'announcement',
                'title' => 'Pengumuman Baru',
                'description' => 'PPDB 2026 telah dipublikasikan',
                'time' => '1 hari yang lalu',
                'icon' => 'fas fa-bullhorn',
                'color' => 'success'
            ],
            [
                'type' => 'gallery',
                'title' => 'Galeri Ditambahkan',
                'description' => '10 foto kegiatan ekstrakurikuler',
                'time' => '3 hari yang lalu',
                'icon' => 'fas fa-images',
                'color' => 'info'
            ],
            [
                'type' => 'contact',
                'title' => 'Pesan Masuk',
                'description' => '5 pesan baru dari pengunjung',
                'time' => '1 minggu yang lalu',
                'icon' => 'fas fa-envelope',
                'color' => 'warning'
            ]
        ];

        $recent_content = [
            [
                'id' => 1,
                'title' => 'Penerimaan Peserta Didik Baru 2026',
                'type' => 'Pengumuman',
                'date' => '15 Nov 2025',
                'status' => 'published',
                'author' => 'Admin'
            ],
            [
                'id' => 2,
                'title' => 'Kegiatan Ekstrakurikuler Pramuka',
                'type' => 'Kegiatan',
                'date' => '14 Nov 2025',
                'status' => 'published',
                'author' => 'Admin'
            ],
            [
                'id' => 3,
                'title' => 'Galeri Foto Upacara Bendera',
                'type' => 'Galeri',
                'date' => '13 Nov 2025',
                'status' => 'draft',
                'author' => 'Admin'
            ]
        ];

        $visitor_statistics = [
            'labels' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            'data' => [180, 220, 195, 210, 185, 260]
        ];

        return view('admin.dashboard', compact(
            'stats', 
            'recent_activities', 
            'recent_content', 
            'visitor_statistics'
        ));
    }
    
    public function visionMission()
    {
        $visionMission = VisionMission::first();
        
        return view('admin.vision-mission', compact('visionMission'));
    }

    public function updateVisionMission(Request $request)
    {
        $request->validate([
            'vision' => 'required',
            'mission' => 'required',
        ]);

        $visionMission = VisionMission::first();
        
        if ($visionMission) {
            $visionMission->update([
                'vision' => $request->vision,
                'mission' => $request->mission,
            ]);
        } else {
            VisionMission::create([
                'vision' => $request->vision,
                'mission' => $request->mission,
            ]);
        }

        return redirect()->route('admin.vision-mission')->with('success', 'Visi dan Misi berhasil diperbarui!');
    }

    public function showVisionMission()
    {
        $visionMission = VisionMission::first();
        
        return view('visi-misi', compact('visionMission'));
    }

    // Academic Calendar Management
    public function academicCalendar()
    {
        $calendars = AcademicCalendar::orderBy('start_date', 'desc')->get();
        
        return view('admin.academic-calendar', compact('calendars'));
    }

    public function storeAcademicCalendar(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'category' => 'required',
            'color' => 'required',
        ]);

        AcademicCalendar::create($request->all());

        return redirect()->route('admin.academic-calendar')->with('success', 'Kalender akademik berhasil ditambahkan!');
    }

    public function updateAcademicCalendar(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'category' => 'required',
            'color' => 'required',
        ]);

        $calendar = AcademicCalendar::findOrFail($id);
        $calendar->update($request->all());

        return redirect()->route('admin.academic-calendar')->with('success', 'Kalender akademik berhasil diperbarui!');
    }

    public function deleteAcademicCalendar($id)
    {
        $calendar = AcademicCalendar::findOrFail($id);
        $calendar->delete();

        return redirect()->route('admin.academic-calendar')->with('success', 'Kalender akademik berhasil dihapus!');
    }

    public function showAcademicCalendar()
    {
        $calendars = AcademicCalendar::where('is_active', true)
            ->orderBy('start_date', 'asc')
            ->get();
        
        return view('kalender-akademik', compact('calendars'));
    }

    // Announcement Management
    public function announcements()
    {
        $announcements = Announcement::orderBy('date', 'desc')->get();
        
        return view('admin.announcements', compact('announcements'));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'required',
            'date' => 'required|date',
        ]);

        Announcement::create($request->all());

        return redirect()->route('admin.announcements')->with('success', 'Pengumuman berhasil ditambahkan!');
    }

    public function updateAnnouncement(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'required',
            'date' => 'required|date',
        ]);

        $announcement = Announcement::findOrFail($id);
        $announcement->update($request->all());

        return redirect()->route('admin.announcements')->with('success', 'Pengumuman berhasil diperbarui!');
    }

    public function deleteAnnouncement($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->delete();

        return redirect()->route('admin.announcements')->with('success', 'Pengumuman berhasil dihapus!');
    }

    public function showAnnouncements()
    {
        $announcements = Announcement::where('is_published', true)
            ->orderBy('date', 'desc')
            ->get();
        
        return view('pengumuman', compact('announcements'));
    }

    // Gallery Management
    public function galleries()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->get();
        
        return view('admin.galleries', compact('galleries'));
    }

    public function storeGallery(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required',
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/gallery'), $imageName);
            
            Gallery::create([
                'title' => $request->title,
                'description' => $request->description,
                'image_path' => 'uploads/gallery/' . $imageName,
                'category' => $request->category,
                'date' => $request->date,
                'is_active' => $request->has('is_active') ? true : false,
            ]);
        }

        return redirect()->route('admin.galleries')->with('success', 'Foto berhasil ditambahkan!');
    }

    public function updateGallery(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'required',
        ]);

        $gallery = Gallery::findOrFail($id);
        
        // Upload new image if provided
        if ($request->hasFile('image')) {
            // Delete old image
            if (file_exists(public_path($gallery->image_path))) {
                unlink(public_path($gallery->image_path));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/gallery'), $imageName);
            $gallery->image_path = 'uploads/gallery/' . $imageName;
        }
        
        $gallery->title = $request->title;
        $gallery->description = $request->description;
        $gallery->category = $request->category;
        $gallery->date = $request->date;
        $gallery->is_active = $request->has('is_active') ? true : false;
        $gallery->save();

        return redirect()->route('admin.galleries')->with('success', 'Foto berhasil diperbarui!');
    }

    public function deleteGallery($id)
    {
        $gallery = Gallery::findOrFail($id);
        
        // Delete image file
        if (file_exists(public_path($gallery->image_path))) {
            unlink(public_path($gallery->image_path));
        }
        
        $gallery->delete();

        return redirect()->route('admin.galleries')->with('success', 'Foto berhasil dihapus!');
    }

    public function showGalleries()
    {
        $galleries = Gallery::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('galeri', compact('galleries'));
    }

    // Activity Management
    public function activities()
    {
        $activities = Activity::orderBy('date', 'desc')->get();
        
        return view('admin.activities', compact('activities'));
    }

    public function storeActivity(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'required',
            'date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        
        // Upload image if provided
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/activities'), $imageName);
            $imagePath = 'uploads/activities/' . $imageName;
        }

        Activity::create([
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'image_path' => $imagePath,
            'date' => $request->date,
            'location' => $request->location,
            'category' => $request->category,
            'is_published' => $request->has('is_published') ? true : false,
        ]);

        return redirect()->route('admin.activities')->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    public function updateActivity(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'excerpt' => 'required',
            'date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $activity = Activity::findOrFail($id);
        
        // Upload new image if provided
        if ($request->hasFile('image')) {
            // Delete old image
            if ($activity->image_path && file_exists(public_path($activity->image_path))) {
                unlink(public_path($activity->image_path));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/activities'), $imageName);
            $activity->image_path = 'uploads/activities/' . $imageName;
        }
        
        $activity->title = $request->title;
        $activity->excerpt = $request->excerpt;
        $activity->content = $request->content;
        $activity->date = $request->date;
        $activity->location = $request->location;
        $activity->category = $request->category;
        $activity->is_published = $request->has('is_published') ? true : false;
        $activity->save();

        return redirect()->route('admin.activities')->with('success', 'Kegiatan berhasil diperbarui!');
    }

    public function deleteActivity($id)
    {
        $activity = Activity::findOrFail($id);
        
        // Delete image file
        if ($activity->image_path && file_exists(public_path($activity->image_path))) {
            unlink(public_path($activity->image_path));
        }
        
        $activity->delete();

        return redirect()->route('admin.activities')->with('success', 'Kegiatan berhasil dihapus!');
    }

    public function showActivities()
    {
        $activities = Activity::where('is_published', true)
            ->orderBy('date', 'desc')
            ->get();
        
        return view('kegiatan', compact('activities'));
    }

    // Organization Structure Management
    public function organizationStructure()
    {
        $structures = OrganizationStructure::orderBy('order', 'asc')->get();
        
        return view('admin.organization-structure', compact('structures'));
    }

    public function storeOrganizationStructure(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'position' => 'required|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = null;
        
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/organization'), $photoName);
            $photoPath = 'uploads/organization/' . $photoName;
        }

        OrganizationStructure::create([
            'name' => $request->name,
            'position' => $request->position,
            'photo_path' => $photoPath,
            'email' => $request->email,
            'phone' => $request->phone,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.organization-structure')->with('success', 'Anggota organisasi berhasil ditambahkan!');
    }

    public function updateOrganizationStructure(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'position' => 'required|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $structure = OrganizationStructure::findOrFail($id);
        
        if ($request->hasFile('photo')) {
            if ($structure->photo_path && file_exists(public_path($structure->photo_path))) {
                unlink(public_path($structure->photo_path));
            }
            
            $photo = $request->file('photo');
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('uploads/organization'), $photoName);
            $structure->photo_path = 'uploads/organization/' . $photoName;
        }
        
        $structure->name = $request->name;
        $structure->position = $request->position;
        $structure->email = $request->email;
        $structure->phone = $request->phone;
        $structure->order = $request->order ?? 0;
        $structure->is_active = $request->has('is_active') ? true : false;
        $structure->save();

        return redirect()->route('admin.organization-structure')->with('success', 'Data berhasil diperbarui!');
    }

    public function deleteOrganizationStructure($id)
    {
        $structure = OrganizationStructure::findOrFail($id);
        
        if ($structure->photo_path && file_exists(public_path($structure->photo_path))) {
            unlink(public_path($structure->photo_path));
        }
        
        $structure->delete();

        return redirect()->route('admin.organization-structure')->with('success', 'Data berhasil dihapus!');
    }

    public function showOrganizationStructure()
    {
        $structures = OrganizationStructure::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();
        
        return view('struktur-organisasi', compact('structures'));
    }
}
