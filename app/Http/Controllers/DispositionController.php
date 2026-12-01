<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDispositionRequest;
use App\Http\Requests\UpdateDispositionRequest;
use App\Mail\DispositionCreated;
use App\Models\Disposition;
use App\Models\Letter;
use App\Models\LetterStatus;
use App\Models\Official;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DispositionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @param Letter $letter
     * @return View
     */
    public function index(Request $request, Letter $letter): View
    {
        return view('pages.transaction.disposition.index', [
            'data' => Disposition::render($letter, $request->search),
            'letter' => $letter,
            'search' => $request->search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param Letter $letter
     * @return View
     */
    public function create(Letter $letter): View
    {
        return view('pages.transaction.disposition.create', [
            'letter' => $letter,
            'statuses' => LetterStatus::all(),
            'officials' => Official::where('is_active', true)->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Letter $letter
     * @param StoreDispositionRequest $request
     * @return RedirectResponse
     */
    public function store(StoreDispositionRequest $request, Letter $letter): RedirectResponse
    {
        try {
            $official = Official::findOrFail($request->official_id);

            $newDisposition = $request->validated();
            $newDisposition['user_id'] = auth()->user()->id;
            $newDisposition['letter_id'] = $letter->id;
            $newDisposition['official_id'] = $official->id;
            $newDisposition['to'] = $official->position; // untuk backward compat & display
            $disposition = Disposition::create($newDisposition);

            try {
                Mail::to($official->email)->send(new DispositionCreated($disposition, $letter));
            } catch (\Throwable $mailException) {
                Log::error('Gagal mengirim email disposisi: ' . $mailException->getMessage());
                return redirect()
                    ->route('transaction.disposition.index', $letter)
                    ->with('success', __('menu.general.success'))
                    ->with('warning', 'Disposisi tersimpan, namun email gagal dikirim.');
            }

            return redirect()
                ->route('transaction.disposition.index', $letter)
                ->with('success', __('menu.general.success'));
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Letter $letter
     * @param Disposition $disposition
     * @return View
     */
    public function edit(Letter $letter, Disposition $disposition): View
    {
        return view('pages.transaction.disposition.edit', [
            'data' => $disposition,
            'letter' => $letter,
            'statuses' => LetterStatus::all(),
            'officials' => Official::where('is_active', true)->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param UpdateDispositionRequest $request
     * @param Letter $letter
     * @param Disposition $disposition
     * @return RedirectResponse
     */
    public function update(UpdateDispositionRequest $request, Letter $letter, Disposition $disposition): RedirectResponse
    {
        try {
            $official = Official::findOrFail($request->official_id);

            $data = $request->validated();
            $data['official_id'] = $official->id;
            $data['to'] = $official->position;
            $disposition->update($data);

            return back()->with('success', __('menu.general.success'));
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Letter $letter
     * @param Disposition $disposition
     * @return RedirectResponse
     */
    public function destroy(Letter $letter, Disposition $disposition): RedirectResponse
    {
        try {
            $disposition->delete();
            return back()->with('success', __('menu.general.success'));
        } catch (\Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}
