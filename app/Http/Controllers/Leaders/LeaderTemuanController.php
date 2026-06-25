<?php

namespace App\Http\Controllers\Leaders;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Temuan;
use App\Models\Team;
use App\Models\RifaMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LeaderTemuanController extends Controller
{
    public function index()
    {
        $teamId = session('login_team_id');
        $temuans = Temuan::with(['category', 'team'])
            ->where('Id_Team', $teamId)
            ->orderBy('Id_Temuan', 'desc')
            ->get();
        $categories = Category::all();
        $teams = Team::all();
        return view('leaders.temuans.index', compact('temuans', 'categories', 'teams'));
    }

    public function store(Request $request)
    {
        $teamId = session('login_team_id');

        $request->validate([
            'Desc_Temuan'        => 'required|max:1000',
            'Date_Temuan'        => 'required|date',
            'Id_Category'        => 'required|exists:categories,Id_Category',
            'NIK_Penemu'         => 'nullable|max:50',
            'Nama_Penemu'        => 'nullable|max:255',
            'Photo_Temuan_1'     => 'nullable|max:10240',
            'Photo_Temuan_2'     => 'nullable|max:10240',
            'Desc_Improvement'   => 'nullable|max:1000',
            'Date_Improvement'   => 'nullable|date',
            'NIK_PIC_Proses'     => 'nullable|max:50',
            'Photo_Improvement_1'=> 'nullable|max:10240',
            'Photo_Improvement_2'=> 'nullable|max:10240',
        ]);

        $data = [
            'Desc_Temuan'      => $request->Desc_Temuan,
            'Date_Temuan'      => $request->Date_Temuan,
            'Status'           => 'open',
            'Id_Category'      => $request->Id_Category,
            'Id_Team'          => $teamId,
            'NIK_Penemu'       => $request->NIK_Penemu,
            'Desc_Improvement' => $request->Desc_Improvement,
            'Date_Improvement' => $request->Date_Improvement,
            'NIK_PIC_Proses'   => $request->NIK_PIC_Proses,
        ];

        $data['Path_Photo_Temuan_1'] = $this->handlePhotoInput($request, 'Photo_Temuan_1');
        $data['Path_Photo_Temuan_2'] = $this->handlePhotoInput($request, 'Photo_Temuan_2');
        $data['Path_Photo_Improvement_1'] = $this->handlePhotoInput($request, 'Photo_Improvement_1');
        $data['Path_Photo_Improvement_2'] = $this->handlePhotoInput($request, 'Photo_Improvement_2');

        $temuan = Temuan::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Temuan berhasil ditambahkan.',
            'data'    => $temuan->load('category', 'team'),
        ]);
    }

    public function show($id)
    {
        $temuan = Temuan::with(['category', 'team'])->findOrFail($id);

        $prev = Temuan::where('Id_Temuan', '<', $id)
            ->where('Id_Team', session('login_team_id'))
            ->orderBy('Id_Temuan', 'desc')
            ->value('Id_Temuan');

        $next = Temuan::where('Id_Temuan', '>', $id)
            ->where('Id_Team', session('login_team_id'))
            ->orderBy('Id_Temuan', 'asc')
            ->value('Id_Temuan');

        return response()->json([
            'success' => true,
            'data'    => $temuan,
            'prev_id' => $prev,
            'next_id' => $next,
        ]);
    }

    public function update(Request $request, $id)
    {
        $temuan = Temuan::findOrFail($id);

        if ($request->has('Status')) {
            $temuan->Status = $request->Status;
        }
        if ($request->has('NIK_PIC_Proses')) {
            $temuan->NIK_PIC_Proses = $request->NIK_PIC_Proses;
        }
        if ($request->has('Desc_Improvement')) {
            $temuan->Desc_Improvement = $request->Desc_Improvement;
        }
        if ($request->has('Date_Improvement')) {
            $temuan->Date_Improvement = $request->Date_Improvement;
        }

        if ($request->hasFile('Photo_Improvement_1')) {
            if ($temuan->Path_Photo_Improvement_1) {
                Storage::disk('uploads')->delete($temuan->Path_Photo_Improvement_1);
            }
            $temuan->Path_Photo_Improvement_1 = $request->file('Photo_Improvement_1')
                ->store('temuans', 'uploads');
        }
        if ($request->hasFile('Photo_Improvement_2')) {
            if ($temuan->Path_Photo_Improvement_2) {
                Storage::disk('uploads')->delete($temuan->Path_Photo_Improvement_2);
            }
            $temuan->Path_Photo_Improvement_2 = $request->file('Photo_Improvement_2')
                ->store('temuans', 'uploads');
        }

        $photoFields = ['Photo_Improvement_1', 'Photo_Improvement_2'];
        foreach ($photoFields as $field) {
            if ($request->has($field . '_data')) {
                $path = $this->saveBase64Image($request->input($field . '_data'), 'temuans');
                if ($path) {
                    $dbField = 'Path_' . str_replace('_data', '', $field);
                    $dbField = str_replace('Photo_', 'Photo_', $dbField);
                    // map correctly
                    if ($field === 'Photo_Improvement_1') {
                        if ($temuan->Path_Photo_Improvement_1) {
                            Storage::disk('uploads')->delete($temuan->Path_Photo_Improvement_1);
                        }
                        $temuan->Path_Photo_Improvement_1 = $path;
                    } elseif ($field === 'Photo_Improvement_2') {
                        if ($temuan->Path_Photo_Improvement_2) {
                            Storage::disk('uploads')->delete($temuan->Path_Photo_Improvement_2);
                        }
                        $temuan->Path_Photo_Improvement_2 = $path;
                    }
                }
            }
        }

        $temuan->save();

        return response()->json([
            'success' => true,
            'message' => 'Temuan berhasil diperbarui.',
            'data'    => $temuan->fresh()->load('category', 'team'),
        ]);
    }

    public function destroy($id)
    {
        $temuan = Temuan::findOrFail($id);

        foreach ([
            'Path_Photo_Temuan_1', 'Path_Photo_Temuan_2',
            'Path_Photo_Improvement_1', 'Path_Photo_Improvement_2'
        ] as $field) {
            if ($temuan->$field) {
                Storage::disk('uploads')->delete($temuan->$field);
            }
        }

        $temuan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Temuan berhasil dihapus.',
        ]);
    }

    public function searchEmployee(Request $request)
    {
        $query = $request->q;
        $limit = 50;

        $employees = RifaMember::leftJoin('divisions', 'employees.division_id', '=', 'divisions.id')
            ->select('employees.nik', 'employees.nama', 'divisions.nama as division_name')
            ->when($query, function ($q) use ($query) {
                $q->where(function ($inner) use ($query) {
                    $inner->where('employees.nik', 'like', "%{$query}%")
                          ->orWhere('employees.nama', 'like', "%{$query}%");
                });
            })
            ->limit($limit)
            ->get();

        $results = $employees->map(function ($e) {
            return [
                'id'   => $e->nik,
                'text' => "{$e->nik} - {$e->nama}" . ($e->division_name ? " ({$e->division_name})" : ''),
                'nik'  => $e->nik,
                'nama' => $e->nama,
            ];
        });

        return response()->json(['results' => $results]);
    }

    public function searchPIC(Request $request)
    {
        $query = $request->q;
        $type  = $request->type;

        $results = collect();

        if (!$type || $type === 'member') {
            $members = RifaMember::where(function ($q) use ($query) {
                $q->where('nik', 'like', "%{$query}%")
                  ->orWhere('nama', 'like', "%{$query}%");
            })->limit(10)->get(['nik', 'nama'])->map(function ($m) {
                return ['id' => $m->nik, 'text' => "{$m->nik} - {$m->nama}", 'type' => 'Member'];
            });
            $results = $results->concat($members);
        }

        if (!$type || $type === 'leader') {
            $leaders = \App\Models\User::where('Id_Type_User', 2)
                ->where(function ($q) use ($query) {
                    $q->where('Username_User', 'like', "%{$query}%")
                      ->orWhere('Name_User', 'like', "%{$query}%");
                })->limit(10)->get(['Id_User', 'Username_User', 'Name_User'])->map(function ($u) {
                    $id = $u->Username_User ?: (string) $u->Id_User;
                    return ['id' => $id, 'text' => "{$id} - {$u->Name_User}", 'type' => 'Leader'];
                });
            $results = $results->concat($leaders);
        }

        if (!$type || $type === 'team') {
            $teams = Team::where(function ($q) use ($query) {
                $q->where('Id_Team', 'like', "%{$query}%")
                  ->orWhere('Name_Team', 'like', "%{$query}%");
            })->limit(10)->get(['Id_Team', 'Name_Team'])->map(function ($t) {
                return ['id' => 'T' . $t->Id_Team, 'text' => "T{$t->Id_Team} - {$t->Name_Team}", 'type' => 'Team'];
            });
            $results = $results->concat($teams);
        }

        if (!$type || $type === 'other') {
            $others = Temuan::select('NIK_PIC_Proses')
                ->whereNotNull('NIK_PIC_Proses')
                ->where('NIK_PIC_Proses', 'like', "%{$query}%")
                ->distinct()
                ->limit(10)
                ->get()->map(function ($t) {
                    return ['id' => $t->NIK_PIC_Proses, 'text' => $t->NIK_PIC_Proses . ' (Other)', 'type' => 'Other'];
                });
            $results = $results->concat($others);
        }

        return response()->json(['results' => $results]);
    }

    public function FilterPIC(Request $request)
    {
        return $this->searchPIC($request);
    }

    public function RotateImage(Request $request)
    {
        $request->validate([
            'filename' => 'required|string',
            'degrees'  => 'required|in:90,180,270',
        ]);

        $filename = $request->filename;
        $degrees  = (int) $request->degrees;
        $fullPath = public_path('uploads/' . $filename);

        if (!file_exists($fullPath)) {
            return response()->json(['success' => false, 'message' => 'File not found.'], 404);
        }

        $imageInfo = getimagesize($fullPath);
        if (!$imageInfo) {
            return response()->json(['success' => false, 'message' => 'Invalid image.'], 400);
        }

        $mime = $imageInfo['mime'];
        if ($mime === 'image/jpeg') {
            $source = imagecreatefromjpeg($fullPath);
        } elseif ($mime === 'image/png') {
            $source = imagecreatefrompng($fullPath);
        } elseif ($mime === 'image/gif') {
            $source = imagecreatefromgif($fullPath);
        } else {
            return response()->json(['success' => false, 'message' => 'Unsupported format.'], 400);
        }

        $rotated = imagerotate($source, -$degrees, 0);
        if ($mime === 'image/jpeg') {
            imagejpeg($rotated, $fullPath, 90);
        } elseif ($mime === 'image/png') {
            imagepng($rotated, $fullPath, 9);
        } elseif ($mime === 'image/gif') {
            imagegif($rotated, $fullPath);
        }

        imagedestroy($source);
        imagedestroy($rotated);

        return response()->json([
            'success'  => true,
            'message'  => 'Gambar berhasil diputar.',
            'file_url' => asset("uploads/{$filename}"),
        ]);
    }

    public function storePhoto(Request $request)
    {
        $request->validate([
            'image_data' => 'required|string',
            'field'      => 'required|string',
        ]);

        $path = $this->saveBase64Image($request->image_data, 'temuans');

        if (!$path) {
            return response()->json(['success' => false, 'message' => 'Gagal menyimpan foto.'], 400);
        }

        return response()->json([
            'success' => true,
            'path'    => $path,
            'url'     => asset("uploads/{$path}"),
        ]);
    }

    private function handlePhotoInput(Request $request, string $field): ?string
    {
        if ($request->hasFile($field)) {
            return $request->file($field)->store('temuans', 'uploads');
        }

        $dataField = $field . '_data';
        if ($request->has($dataField) && !empty($request->input($dataField))) {
            return $this->saveBase64Image($request->input($dataField), 'temuans');
        }

        return null;
    }

    private function saveBase64Image(?string $dataUrl, string $subdir): ?string
    {
        if (!$dataUrl || !str_contains($dataUrl, ';base64,')) {
            return null;
        }

        $parts = explode(';base64,', $dataUrl);
        $mimeParts = explode('/', $parts[0] ?? '');
        $ext = ($mimeParts[1] ?? 'png') === 'jpeg' ? 'jpg' : ($mimeParts[1] ?? 'png');
        $ext = $ext === 'jpg' ? 'jpg' : ($ext === 'png' ? 'png' : 'jpg');

        $decoded = base64_decode($parts[1] ?? '');
        if (!$decoded) {
            return null;
        }

        $filename = uniqid('photo_', true) . '.' . $ext;
        $path = $subdir . '/' . $filename;
        Storage::disk('uploads')->put($path, $decoded);

        return $path;
    }
}
