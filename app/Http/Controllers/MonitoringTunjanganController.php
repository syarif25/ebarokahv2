<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitoringTunjanganController extends Controller
{
    public function index()
    {
        $daftarLembaga = DB::table('lembaga')
            ->orderBy('nama_lembaga', 'asc')
            ->get(['id_lembaga', 'nama_lembaga']);

        return view('laporan.monitoring-tunjangan.index', compact('daftarLembaga'));
    }

    private function buildQuery(Request $request)
    {
        $idLembaga = $request->input('id_lembaga');
        $kategoriFilter = $request->input('kategori');
        $jenisTunjangan = $request->input('jenis_tunjangan');
        $today = date('Y-m-d');

        $queries = [];

        // 1. Struktural (tabel penempatan)
        if (!$kategoriFilter || $kategoriFilter === 'Struktural') {
            $q1 = DB::table('penempatan as p')
                ->join('umana as u', 'p.nik', '=', 'u.nik')
                ->join('lembaga as l', 'p.id_lembaga', '=', 'l.id_lembaga')
                ->leftJoin('ketentuan_barokah as kb', 'p.id_ketentuan', '=', 'kb.id_ketentuan')
                ->where(function ($q) use ($today) {
                    $q->whereNull('p.tgl_selesai')
                      ->orWhere('p.tgl_selesai', '0000-00-00')
                      ->orWhere('p.tgl_selesai', '>=', $today);
                })
                ->select(
                    'u.nik',
                    'u.nama_lengkap',
                    'u.gelar_depan',
                    'u.gelar_belakang',
                    'u.status_sertifikasi',
                    'u.status_nikah',
                    DB::raw("'Struktural' as kategori"),
                    'l.id_lembaga',
                    'l.nama_lembaga',
                    DB::raw('COALESCE(kb.nama_jabatan, p.jabatan_lembaga, "-") as jabatan_ik'),
                    DB::raw("'-' as gty_dty"),
                    'p.tunj_kel',
                    'p.tunj_anak',
                    'p.tunj_mp',
                    'p.kehormatan'
                );

            if ($idLembaga) {
                $q1->where('p.id_lembaga', $idLembaga);
            }

            if ($jenisTunjangan === 'tunkel') {
                $q1->where('p.tunj_kel', 'Ya');
            } elseif ($jenisTunjangan === 'tunj_anak') {
                $q1->where('p.tunj_anak', 'Ya');
            } elseif ($jenisTunjangan === 'tunj_mp') {
                $q1->where('p.tunj_mp', 'Ya');
            } elseif ($jenisTunjangan === 'kehormatan') {
                $q1->where('p.kehormatan', 'Ya');
            } elseif ($jenisTunjangan === 'sertifikasi') {
                $q1->where('u.status_sertifikasi', 'Sudah');
            }

            $queries[] = $q1;
        }

        // 2. Pengajar (tabel pengajar)
        if (!$kategoriFilter || $kategoriFilter === 'Pengajar') {
            $q2 = DB::table('pengajar as pg')
                ->join('umana as u', 'pg.nik', '=', 'u.nik')
                ->join('lembaga as l', 'pg.id_lembaga', '=', 'l.id_lembaga')
                ->where(function ($q) use ($today) {
                    $q->whereNull('pg.tgl_selesai')
                      ->orWhere('pg.tgl_selesai', '0000-00-00')
                      ->orWhere('pg.tgl_selesai', '>=', $today);
                })
                ->select(
                    'u.nik',
                    'u.nama_lengkap',
                    'u.gelar_depan',
                    'u.gelar_belakang',
                    'u.status_sertifikasi',
                    'u.status_nikah',
                    DB::raw("'Pengajar' as kategori"),
                    'l.id_lembaga',
                    'l.nama_lembaga',
                    DB::raw("COALESCE(pg.kategori, '-') as jabatan_ik"),
                    DB::raw("CASE WHEN u.status_sertifikasi = 'Sudah' THEN 'Serdos' ELSE 'Tidak' END as gty_dty"),
                    'pg.tunj_kel',
                    'pg.tunj_anak',
                    DB::raw("'-' as tunj_mp"),
                    'pg.kehormatan'
                );

            if ($idLembaga) {
                $q2->where('pg.id_lembaga', $idLembaga);
            }

            if ($jenisTunjangan === 'tunkel') {
                $q2->where('pg.tunj_kel', 'Ya');
            } elseif ($jenisTunjangan === 'tunj_anak') {
                $q2->where('pg.tunj_anak', 'Ya');
            } elseif ($jenisTunjangan === 'tunj_mp') {
                // Pengajar tidak memiliki tunj_mp terpisah
                $q2->whereRaw('1 = 0');
            } elseif ($jenisTunjangan === 'kehormatan') {
                $q2->where('pg.kehormatan', 'Ya');
            } elseif ($jenisTunjangan === 'sertifikasi') {
                $q2->where('u.status_sertifikasi', 'Sudah');
            }

            $queries[] = $q2;
        }

        if (empty($queries)) {
            return collect();
        }

        $union = array_shift($queries);
        foreach ($queries as $q) {
            $union->unionAll($q);
        }

        return DB::query()
            ->fromSub($union, 't')
            ->orderBy('t.nama_lengkap', 'asc')
            ->orderBy('t.kategori', 'desc')
            ->get();
    }

    public function data(Request $request)
    {
        $rows = $this->buildQuery($request);

        $data = [];
        foreach ($rows as $row) {
            $nama = trim(($row->gelar_depan ? $row->gelar_depan . ' ' : '') . $row->nama_lengkap . ($row->gelar_belakang ? ', ' . $row->gelar_belakang : ''));

            $katBadge = $row->kategori === 'Struktural'
                ? '<span class="badge me-1" style="background-color: #0284c7; color: #fff; border-radius: 12px; padding: 3px 9px; font-size: 11px;">Struktural</span>'
                : '<span class="badge me-1" style="background-color: #00a15d; color: #fff; border-radius: 12px; padding: 3px 9px; font-size: 11px;">Pengajar</span>';

            $badgeBool = function ($val) {
                if ($val === '-' || $val === null) {
                    return '<span class="text-muted">-</span>';
                }
                return $val === 'Ya'
                    ? '<span class="badge bg-success text-white px-2 py-1" style="border-radius: 12px; font-size: 11px;"><i class="fas fa-check me-1"></i>Ya</span>'
                    : '<span class="badge bg-danger text-white px-2 py-1" style="border-radius: 12px; font-size: 11px;">Tidak</span>';
            };

            $data[] = [
                'nik' => $row->nik,
                'nama_lengkap' => $nama,
                'nama_html' => '<strong class="text-dark">' . e($nama) . '</strong>',
                'kategori' => $row->kategori,
                'lembaga' => $row->nama_lembaga,
                'lembaga_html' => $katBadge . '<div class="mt-1 text-dark">' . e($row->nama_lembaga) . '</div>',
                'jabatan_ik' => e($row->jabatan_ik),
                'sertifikasi' => e($row->status_sertifikasi ?: 'Belum'),
                'status_nikah' => e($row->status_nikah ?: '-'),
                'tunkel' => $row->tunj_kel ?: 'Tidak',
                'tunkel_html' => $badgeBool($row->tunj_kel),
                'tunj_anak' => $row->tunj_anak ?: 'Tidak',
                'tunj_anak_html' => $badgeBool($row->tunj_anak),
                'tunj_mp' => $row->tunj_mp ?: '-',
                'tunj_mp_html' => $badgeBool($row->tunj_mp),
                'kehormatan' => $row->kehormatan ?: 'Tidak',
                'kehormatan_html' => $badgeBool($row->kehormatan),
                'aksi' => '<button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm font-weight-bold btn-detail-tunjangan" data-nik="' . e($row->nik) . '" data-nama="' . e($nama) . '"><i class="fas fa-eye me-1"></i> Detail</button>'
            ];
        }

        return response()->json(['data' => $data]);
    }

    public function exportExcel(Request $request)
    {
        $list = $this->buildQuery($request);
        $filename = 'Monitoring_Tunjangan_Umana_' . date('Ymd_His') . '.xls';

        return response()->view('laporan.monitoring-tunjangan.excel', compact('list'), 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
