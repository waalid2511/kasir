<?php

namespace App\Http\Controllers;

use App\Models\Advisor;
use App\Models\Student;
use Illuminate\Http\Request;

class PklController extends Controller
{
    /**
     * Halaman dashboard / data akademik
     */
    public function dashboard(Request $request)
    {
        $student = Student::firstOrCreate(['user_id' => $request->user()->id]);
        return view('pkl.academic', compact('student'));
    }

    /**
     * Simpan profile mahasiswa
     */
    public function saveProfile(Request $request)
    {
        $data = $request->validate([
            'semester' => ['required', 'integer', 'between:6,13'],
            'ipk' => ['required', 'numeric'],
            'sks' => ['required', 'integer'],
        ]);

        $student = Student::firstOrCreate(['user_id' => $request->user()->id]);
        $student->fill($data);

        $eligibleSemester = $student->semester >= 6 && $student->semester <= 13;
        $eligibleIpk = $student->ipk >= 2.75;
        $eligibleSks = $student->sks >= 110;

        if ($eligibleSemester && $eligibleIpk && $eligibleSks) {
            $student->status = 'eligible';
            $messages = [
                'Anda memenuhi syarat untuk mengikuti PKL.',
                'Lanjutkan dengan memilih dosen pembimbing.',
            ];
        } else {
            $student->status = 'ineligible';
            $messages = array_filter([
                $eligibleSemester ? null : 'Semester minimal adalah semester 6.',
                $eligibleSks ? null : 'Minimal SKS adalah 110.',
                $eligibleIpk ? null : 'Minimal IPK adalah 2.75.',
            ]);
        }

        $student->save();

        if ($student->status === 'eligible') {
            return redirect()->route('advisor.form')->with('status', $messages);
        }

        return back()->with('status', $messages);
    }

    /**
     * Halaman pilih dosen pembimbing
     */
    public function advisor(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();

        // Hanya boleh mahasiswa eligible atau yang sudah upload proposal
        abort_unless(in_array($student->status, ['eligible', 'proposal_uploaded'], true), 403);

        // Ambil semua advisor
        $advisors = Advisor::all();

        // Tampilkan view meski proposal belum ada
        return view('pkl.advisor', compact('student', 'advisors'));
    }

    /**
     * Submit pemilihan dosen pembimbing
     */
    public function selectAdvisor(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();
        abort_unless(in_array($student->status, ['eligible', 'proposal_uploaded'], true), 403);

        $data = $request->validate([
            'advisor_id' => ['required', 'exists:advisors,id'],
            'title' => ['required', 'string', 'min:3'],
        ]);

        // Buat atau update proposal
        $student->proposal()->updateOrCreate(
            [],
            [
                'advisor_id' => $data['advisor_id'],
                'title' => $data['title'],
                'file_path' => optional($student->proposal)->file_path ?? 'dummy.pdf', // placeholder file_path
            ]
        );

        return redirect()->route('proposal.form')->with('status', [
            'Dosen pembimbing berhasil dipilih. Silakan upload proposal.'
        ]);
    }

    /**
     * Halaman upload proposal
     */
    public function proposal(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();
        abort_unless(in_array($student->status, ['eligible', 'proposal_uploaded'], true), 403);

        return view('pkl.proposal', compact('student'));
    }

    /**
     * Upload file proposal
     */
    public function uploadProposal(Request $request)
    {
        $student = Student::where('user_id', $request->user()->id)->firstOrFail();
        abort_unless(in_array($student->status, ['eligible', 'proposal_uploaded'], true), 403);

        $data = $request->validate([
            'proposal_file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        $path = $data['proposal_file']->store('proposals', 'public');

        // Update proposal record
        $student->proposal()->updateOrCreate(
            [],
            [
                'advisor_id' => optional($student->proposal)->advisor_id,
                'title' => optional($student->proposal)->title ?? 'Proposal PKL',
                'file_path' => $path,
            ]
        );

        $student->status = 'proposal_uploaded';
        $student->save();

        return back()->with('status', ['Proposal Anda berhasil diupload.']);
    }
}
