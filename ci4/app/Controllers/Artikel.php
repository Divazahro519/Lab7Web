<?php 

namespace App\Controllers; 

use App\Models\ArtikelModel; 
use App\Models\KategoriModel; 
use CodeIgniter\Exceptions\PageNotFoundException;

class Artikel extends BaseController 
{ 
    // == HALAMAN UTAMA CLIENT ==
    public function index()
    {
        $artikelModel = new ArtikelModel();
        
        $data['artikel'] = $artikelModel->select('artikel.*, kategori.nama_kategori')
                                        ->join('kategori', 'kategori.id_kategori = artikel.id_kategori', 'left')
                                        ->findAll();
                                        
        $data['title'] = "Portal Berita Resmi";

        return view('artikel/index', $data);
    }

    // Halaman Detail Artikel Berdasarkan Slug
    public function view($slug)
    {
        $model = new ArtikelModel();
        $artikel = $model->where('slug', $slug)->first();

        if (!$artikel) {
            throw PageNotFoundException::forPageNotFound();
        }

        $title = $artikel['judul'];
        return view('artikel/detail', compact('artikel', 'title'));
    }

// == MODIFIKASI MODUL 9: DASHBOARD KELOLA ADMIN (AJAX VERSION) ==
    public function admin_index()
    {
        $title = 'Daftar Artikel (Admin)';
        $model = new ArtikelModel();
        
        $q = $this->request->getVar('q') ?? '';
        $kategori_id = $this->request->getVar('kategori_id') ?? '';
        $page = $this->request->getVar('page') ?? 1;

        // PERBAIKAN: Langsung chaining ke objek $model agar internal pager aktif sempurna
        $model->select('artikel.*, kategori.nama_kategori')
              ->join('kategori', 'kategori.id_kategori = artikel.id_kategori', 'left');

        if ($q != '') {
            $model->like('artikel.judul', $q);
        }

        if ($kategori_id != '') {
            $model->where('artikel.id_kategori', $kategori_id);
        }

        // Membatasi data maksimal 5 per halaman
        $artikel = $model->paginate(5, 'default', $page);
        $pager = $model->pager;

        $pagerLinks = [];
        if ($pager) {
            $pageCount = $pager->getPageCount('default');
            $currentPage = $pager->getCurrentPage('default');
            
            for ($i = 1; $i <= $pageCount; $i++) {
                $pagerLinks[] = [
                    'url'    => $pager->getPageURI($i, 'default'),
                    'title'  => (string)$i,
                    'active' => ($i == $currentPage)
                ];
            }
        }

        $data = [
            'title'       => $title,
            'q'           => $q,
            'kategori_id' => $kategori_id,
            'artikel'     => $artikel,
            'pager'       => [
                'links' => $pagerLinks
            ]
        ];

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($data);
        } else {
            $kategoriModel = new KategoriModel();
            $data['kategori'] = $kategoriModel->findAll();
            return view('artikel/admin_index', $data);
        }
    }

    // Fungsi Tambah Artikel Baru (Modul 7)
    public function add()
    {
        $kategoriModel = new KategoriModel();
        $validation = \Config\Services::validation();

        $validation->setRules([
            'judul' => 'required|min_length[5]',
            'isi'   => 'required',
            'gambar' => [
                'rules' => 'uploaded[gambar]|max_size[gambar,1024]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'uploaded' => 'Harus memilih file gambar terlebih dahulu.',
                    'max_size' => 'Ukuran file gambar maksimal adalah 1MB.',
                    'is_image' => 'File yang Anda pilih bukan gambar yang valid.',
                    'mime_in'  => 'Format gambar harus berupa JPG, JPEG, atau PNG.'
                ]
            ]
        ]);

        if ($validation->withRequest($this->request)->run()) {
            $file = $this->request->getFile('gambar');
            $namaGambar = $file->getRandomName();

            $file->move(ROOTPATH . 'public/gambar', $namaGambar);

            $artikel = new ArtikelModel();
            $artikel->insert([
                'judul'       => $this->request->getPost('judul'),
                'isi'         => $this->request->getPost('isi'),
                'id_kategori' => $this->request->getPost('id_kategori'),
                'slug'        => url_title($this->request->getPost('judul'), '-', true),
                'gambar'      => $namaGambar,
            ]);

            return redirect()->to('admin/artikel');
        }

        $data['title'] = "Tambah Artikel";
        $data['kategori'] = $kategoriModel->findAll();
        $data['validation'] = $validation;

        return view('artikel/form_add', $data);
    }

    // == METHOD EDIT DENGAN VALIDASI ==
    public function edit($id)
    {
        $artikelModel = new ArtikelModel();
        $kategoriModel = new KategoriModel();
        $validation = \Config\Services::validation();

        $artikelData = $artikelModel->where('id', $id)->first();

        if (!$artikelData) {
            throw PageNotFoundException::forPageNotFound();
        }

        $validation->setRules([
            'judul' => 'required|min_length[5]',
            'isi'   => 'required',
            'gambar' => [
                'rules' => 'max_size[gambar,1024]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran file gambar maksimal adalah 1MB.',
                    'is_image' => 'File yang Anda pilih bukan gambar yang valid.',
                    'mime_in'  => 'Format gambar harus berupa JPG, JPEG, atau PNG.'
                ]
            ]
        ]);

        if ($validation->withRequest($this->request)->run()) {
            $file = $this->request->getFile('gambar');
            $namaGambar = $artikelData['gambar'];

            if ($file && $file->isValid() && !$file->hasMoved()) {
                $namaGambar = $file->getRandomName();
                $file->move(ROOTPATH . 'public/gambar', $namaGambar);
                
                if (!empty($artikelData['gambar']) && file_exists(ROOTPATH . 'public/gambar/' . $artikelData['gambar'])) {
                    unlink(ROOTPATH . 'public/gambar/' . $artikelData['gambar']);
                }
            }

            $artikelModel->update($id, [
                'judul'       => $this->request->getPost('judul'),
                'isi'         => $this->request->getPost('isi'),
                'id_kategori' => $this->request->getPost('id_kategori'),
                'slug'        => url_title($this->request->getPost('judul'), '-', true),
                'gambar'      => $namaGambar
            ]);
            return redirect()->to('admin/artikel');
        }

        $data['title'] = "Edit Artikel";
        $data['artikel'] = $artikelData; 
        $data['kategori'] = $kategoriModel->findAll();
        $data['validation'] = $validation;

        return view('artikel/form_edit', $data);
    }

    // Fungsi Hapus Artikel
    public function delete($id)
    {
        $artikel = new ArtikelModel();
        $artikel->delete($id);
        return redirect()->to('admin/artikel');
    }
}