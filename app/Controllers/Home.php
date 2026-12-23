<?php
namespace App\Controllers;

class Home extends BaseController
{
    private const MEMBERS = ['Kak Nina', 'Kak Dina', 'Kak Mega', 'Koh Alga', 'Kak Timothy', 'Mas Andri', 'Mas Ivan', 'Mas Putra', 'Mas Fajar', 'Mas Anton', 'Mba Mega', 'Nabil'];

    private function db()
    {
        $db = db_connect();
        $db->query('CREATE TABLE IF NOT EXISTS wishes (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, body TEXT, photo TEXT)');
        $db->query('CREATE TABLE IF NOT EXISTS settings (k TEXT PRIMARY KEY, v TEXT)');
        return $db;
    }

    private function json(array $data, int $code = 200)
    {
        return $this->response->setStatusCode($code)->setJSON($data);
    }

    public function index()
    {
        if (! session('me') && $this->request->getGet('tamu') === null) {
            return redirect()->to(site_url('login'));
        }
        return view('home', ['members' => self::MEMBERS]);
    }

    public function loginPage()
    {
        return view('home', ['members' => self::MEMBERS, 'login' => true]);
    }

    public function logoutPage()
    {
        return session('me') ? redirect()->to(site_url('/')) : view('home', ['members' => self::MEMBERS, 'bye' => true]);
    }

    public function state()
    {
        $db = $this->db();
        return $this->json([
            'me'     => session('me'),
            'cfg'    => array_column($db->table('settings')->get()->getResultArray(), 'v', 'k'),
            'wishes' => $db->table('wishes')->orderBy('id', 'DESC')->get()->getResultArray(),
        ]);
    }

    public function login()
    {
        if (! service('throttler')->check('login_' . md5($this->request->getIPAddress()), 60, MINUTE)) {
            return $this->json(['error' => 'Terlalu banyak percobaan. Tunggu sebentar.'], 429);
        }
        $name = (string) $this->request->getPost('name');
        if (! in_array($name, self::MEMBERS, true) || ! hash_equals((string) env('party.password', 'password123'), (string) $this->request->getPost('password'))) {
            return $this->json(['error' => 'Nama atau password salah.'], 401);
        }
        session()->regenerate();
        session()->set('me', $name);
        return $this->json([]);
    }

    public function logout()
    {
        session()->remove('me');
        return $this->json([]);
    }

    public function wish()
    {
        $me   = session('me');
        $body = trim((string) $this->request->getPost('body'));
        if (! $me) {
            return $this->json(['error' => 'Masuk dulu.'], 401);
        }
        if ($body === '' || mb_strlen($body) > 400) {
            return $this->json(['error' => 'Ucapan wajib diisi, maksimal 400 huruf.'], 422);
        }
        $photo = '';
        $f     = $this->request->getFile('photo');
        if ($f && $f->getError() !== UPLOAD_ERR_NO_FILE) {
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$f->isValid() ? $f->getMimeType() : ''] ?? null;
            if (! $ext || $f->getSize() > 2 * 1024 * 1024) {
                return $this->json(['error' => 'Foto harus JPG, PNG, atau WEBP, maksimal 2 MB.'], 422);
            }
            $file = bin2hex(random_bytes(12)) . '.' . $ext;
            $f->move(FCPATH . 'uploads', $file);
            $photo = 'uploads/' . $file;
        }
        $this->db()->table('wishes')->insert(['name' => $me, 'body' => $body, 'photo' => $photo]);
        return $this->json([]);
    }

    private function remove(array $where): void
    {
        $db = $this->db();
        foreach ($db->table('wishes')->where($where)->get()->getResultArray() as $w) {
            if ($w['photo'] && is_file(FCPATH . $w['photo'])) {
                unlink(FCPATH . $w['photo']);
            }
        }
        $db->table('wishes')->where($where)->delete();
    }

    public function delete()
    {
        $me = session('me');
        if (! $me) {
            return $this->json(['error' => 'Masuk dulu.'], 401);
        }
        $where = ['id' => (int) $this->request->getPost('id')];
        if ($me !== 'Nabil') {
            $where['name'] = $me;
        }
        $this->remove($where);
        return $this->json([]);
    }

    public function settings()
    {
        if (session('me') !== 'Nabil') {
            return $this->json(['error' => 'Khusus admin.'], 403);
        }
        foreach (['title', 'sub', 'rpg'] as $k) {
            $this->db()->table('settings')->replace(['k' => $k, 'v' => mb_substr((string) $this->request->getPost($k), 0, 600)]);
        }
        return $this->json([]);
    }

    public function reset()
    {
        if (session('me') !== 'Nabil') {
            return $this->json(['error' => 'Khusus admin.'], 403);
        }
        $this->remove(['id >' => 0]);
        $this->db()->table('settings')->emptyTable();
        return $this->json([]);
    }
}
