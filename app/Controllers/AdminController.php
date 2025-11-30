<?php namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\JadwalModel;
use App\Models\LayananModel;
use App\Models\NotifikasiModel;
use App\Models\LaporanModel;
use App\Models\UserModel;
use App\Models\KeranjangModel;
use CodeIgniter\Controller;

class AdminController extends Controller
{
    public function index()
    {
        $booking = new BookingModel();
        $notif = new NotifikasiModel();

        $counts = [
            'total' => $booking->countAllResults(),
            'pending' => $booking->where('status', 'pending')->countAllResults(),
            'batal' => $booking->where('status', 'batal')->countAllResults(),
            'notif_unread' => $notif->where('status', 'belum')->countAllResults(),
        ];

        return view('admin/dashboard', compact('counts'));
    }

    public function bookings()
    {
        $bookings = (new BookingModel())->orderBy('id', 'desc')->findAll();
        return view('admin/bookings', compact('bookings'));
    }
    public function bookingsStore()
    {
        $m = new BookingModel();
        $data = [
            'status' => $this->request->getPost('status'),
            'tanggal' => $this->request->getPost('tanggal'),
            'catatan' => $this->request->getPost('catatan'),
            'id_user' => (int)$this->request->getPost('id_user'),
            'id_layanan' => (int)$this->request->getPost('id_layanan'),
            'id_jadwal' => (int)$this->request->getPost('id_jadwal'),
        ];
        $m->insert($data);
        return redirect()->to(base_url('admin/bookings'));
    }
    public function bookingsUpdate($id)
    {
        $m = new BookingModel();
        $data = [
            'status' => $this->request->getPost('status'),
            'catatan' => $this->request->getPost('catatan'),
        ];
        $m->update($id, array_filter($data, fn($v) => $v !== null));
        return redirect()->to(base_url('admin/bookings'));
    }
    public function bookingsDelete($id)
    {
        (new BookingModel())->delete($id);
        return redirect()->to(base_url('admin/bookings'));
    }

    public function jadwal()
    {
        $jadwal = (new JadwalModel())->orderBy('tanggal', 'desc')->findAll();
        return view('admin/jadwal', compact('jadwal'));
    }
    public function jadwalStore()
    {
        $m = new JadwalModel();
        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'waktu_mulai' => $this->request->getPost('waktu_mulai'),
            'waktu_selesai' => $this->request->getPost('waktu_selesai'),
            'status' => $this->request->getPost('status'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];
        $m->insert($data);
        return redirect()->to(base_url('admin/jadwal'));
    }
    public function jadwalUpdate($id)
    {
        $m = new JadwalModel();
        $data = [
            'tanggal' => $this->request->getPost('tanggal'),
            'waktu_mulai' => $this->request->getPost('waktu_mulai'),
            'waktu_selesai' => $this->request->getPost('waktu_selesai'),
            'status' => $this->request->getPost('status'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];
        $m->update($id, array_filter($data, fn($v) => $v !== null));
        return redirect()->to(base_url('admin/jadwal'));
    }
    public function jadwalDelete($id)
    {
        (new JadwalModel())->delete($id);
        return redirect()->to(base_url('admin/jadwal'));
    }

    public function layanan()
    {
        $layanan = (new LayananModel())->orderBy('id', 'desc')->findAll();
        return view('admin/layanan', compact('layanan'));
    }
    public function layananStore()
    {
        $m = new LayananModel();
        $file = $this->request->getFile('picture');
        $picture = $this->request->getPost('picture');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/layanan';
            if (! is_dir($dir)) { @mkdir($dir, 0775, true); }
            $name = $file->getRandomName();
            $file->move($dir, $name);
            $picture = 'uploads/layanan/' . $name;
        }
        $data = [
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'harga' => $this->request->getPost('harga'),
            'picture' => $picture,
        ];
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('layanan');
        if (in_array('category', $fields, true)) {
            $data['category'] = $this->request->getPost('category');
        }
        $m->insert($data);
        return redirect()->to(base_url('admin/layanan'));
    }
    public function layananUpdate($id)
    {
        $m = new LayananModel();
        $file = $this->request->getFile('picture');
        $picture = $this->request->getPost('picture');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/layanan';
            if (! is_dir($dir)) { @mkdir($dir, 0775, true); }
            $name = $file->getRandomName();
            $file->move($dir, $name);
            $picture = 'uploads/layanan/' . $name;
        }
        $data = [
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'harga' => $this->request->getPost('harga'),
            'picture' => $picture,
        ];
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('layanan');
        if (in_array('category', $fields, true)) {
            $data['category'] = $this->request->getPost('category');
        }
        $m->update($id, array_filter($data, fn($v) => $v !== null));
        return redirect()->to(base_url('admin/layanan'));
    }
    public function layananDelete($id)
    {
        (new LayananModel())->delete($id);
        return redirect()->to(base_url('admin/layanan'));
    }

    public function notifikasi()
    {
        $notifikasi = (new NotifikasiModel())->orderBy('id', 'desc')->findAll();
        return view('admin/notifikasi', compact('notifikasi'));
    }
    public function notifikasiStore()
    {
        $m = new NotifikasiModel();
        $data = [
            'pesan' => $this->request->getPost('pesan'),
            'status' => $this->request->getPost('status'),
            'tanggal' => $this->request->getPost('tanggal'),
            'id_user' => (int)$this->request->getPost('id_user'),
        ];
        $m->insert($data);
        return redirect()->to(base_url('admin/notifikasi'));
    }
    public function notifikasiUpdate($id)
    {
        $m = new NotifikasiModel();
        $data = [
            'pesan' => $this->request->getPost('pesan'),
            'status' => $this->request->getPost('status'),
            'tanggal' => $this->request->getPost('tanggal'),
        ];
        $m->update($id, array_filter($data, fn($v) => $v !== null));
        return redirect()->to(base_url('admin/notifikasi'));
    }
    public function notifikasiDelete($id)
    {
        (new NotifikasiModel())->delete($id);
        return redirect()->to(base_url('admin/notifikasi'));
    }

    public function laporan()
    {
        $laporanModel = new LaporanModel();
        $laporan = $laporanModel->orderBy('id', 'desc')->findAll();

        $summary = [
            'total_booking' => array_sum(array_column($laporan, 'total_booking')),
            'total_pendapatan' => array_sum(array_map(fn($r) => (float)($r['total_pendapatan'] ?? 0), $laporan)),
        ];

        return view('admin/laporan', compact('laporan', 'summary'));
    }
    public function laporanStore()
    {
        $m = new LaporanModel();
        $data = [
            'periode' => $this->request->getPost('periode'),
            'total_booking' => (int)$this->request->getPost('total_booking'),
            'total_pendapatan' => $this->request->getPost('total_pendapatan'),
            'dibuat_pada' => $this->request->getPost('dibuat_pada'),
        ];
        $m->insert($data);
        return redirect()->to(base_url('admin/laporan'));
    }
    public function laporanUpdate($id)
    {
        $m = new LaporanModel();
        $data = [
            'periode' => $this->request->getPost('periode'),
            'total_booking' => (int)$this->request->getPost('total_booking'),
            'total_pendapatan' => $this->request->getPost('total_pendapatan'),
            'dibuat_pada' => $this->request->getPost('dibuat_pada'),
        ];
        $m->update($id, array_filter($data, fn($v) => $v !== null));
        return redirect()->to(base_url('admin/laporan'));
    }
    public function laporanDelete($id)
    {
        (new LaporanModel())->delete($id);
        return redirect()->to(base_url('admin/laporan'));
    }

    public function users()
    {
        $users = (new UserModel())->orderBy('id', 'desc')->findAll();
        return view('admin/users', compact('users'));
    }
    public function usersStore()
    {
        $m = new UserModel();
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role' => $this->request->getPost('role'),
        ];
        if (! $m->save($data)) {
            return redirect()->back()->withInput();
        }
        return redirect()->to(base_url('admin/users'));
    }
    public function usersUpdate($id)
    {
        $m = new UserModel();
        $data = [
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role' => $this->request->getPost('role'),
        ];
        if (! $m->update($id, array_filter($data, fn($v) => $v !== null && $v !== ''))) {
            return redirect()->back()->withInput();
        }
        return redirect()->to(base_url('admin/users'));
    }
    public function usersDelete($id)
    {
        (new UserModel())->delete($id);
        return redirect()->to(base_url('admin/users'));
    }

    public function keranjang()
    {
        $keranjang = (new KeranjangModel())->orderBy('id', 'desc')->findAll();
        return view('admin/keranjang', compact('keranjang'));
    }
}
