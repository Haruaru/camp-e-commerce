<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TentangKamiController extends Controller
{
    private $sections = [
        'siapa-kami' => 'Siapa Kami',
        'visi' => 'Visi',
        'misi' => 'Misi'
    ];

    private function getContentPath($section)
    {
        return "tentang-kami/{$section}.txt";
    }

    private function getContent($section)
    {
        $path = $this->getContentPath($section);
        
        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->get($path);
        }

        
        $defaults = [
            'siapa-kami' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis et tortor fringilla, ambatukam',
            'visi' => 'Menjadi penyedia layanan terbaik di bidang sewa perlengkapan',
            'misi' => 'Memberikan layanan cepat, berkualitas, dan ramah kepada pelanggan.'
        ];

        return $defaults[$section] ?? '';
    }

    public function index()
    {
        $content = [];
        foreach ($this->sections as $key => $title) {
            $content[$key] = $this->getContent($key);
        }

        return view('admin.tentang-kami.index', compact('content'));
    }

    public function edit($section)
    {
        if (!isset($this->sections[$section])) {
            abort(404);
        }

        $content = $this->getContent($section);
        $title = $this->sections[$section];

        return view('admin.tentang-kami.edit', compact('section', 'content', 'title'));
    }

    public function update(Request $request, $section)
    {
        if (!isset($this->sections[$section])) {
            abort(404);
        }

        $request->validate([
            'content' => 'required|string|max:5000'
        ]);

        $path = $this->getContentPath($section);
        Storage::disk('local')->put($path, $request->content);

        return redirect()->route('admin.tentang-kami.index')
            ->with('success', 'Konten berhasil diperbarui!');
    }
}


