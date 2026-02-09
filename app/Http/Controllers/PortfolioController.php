<?php

namespace App\Http\Controllers;

use App\Mail\PortfolioContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PortfolioController extends Controller
{
    public function profileImage()
    {
        $asset = config('portfolio.assets.profile_image');

        if (empty($asset['path']) || ! file_exists($asset['path'])) {
            abort(404);
        }

        $mime = $asset['mime'] ?? mime_content_type($asset['path']) ?: 'image/jpeg';

        return response()->file($asset['path'], [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public function resumePreview()
    {
        $asset = config('portfolio.assets.resume_pdf');

        if (empty($asset['path']) || ! file_exists($asset['path'])) {
            abort(404);
        }

        $downloadName = $asset['download_name'] ?? 'Resume.pdf';
        $mime = $asset['mime'] ?? 'application/pdf';

        return response()->file($asset['path'], [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $downloadName . '"',
        ]);
    }

    public function resumeDownload()
    {
        $asset = config('portfolio.assets.resume_pdf');

        if (empty($asset['path']) || ! file_exists($asset['path'])) {
            abort(404);
        }

        $downloadName = $asset['download_name'] ?? 'Resume.pdf';

        return response()->download($asset['path'], $downloadName);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:200'],
            'message' => ['required', 'string', 'max:4000'],
            'website' => ['nullable', 'string', 'max:200'],
        ]);

        if (! empty($validated['website'])) {
            return back()->with('status', 'Thanks! Your message has been received.');
        }

        $to = config('portfolio.contact_to');

        if (! empty($to)) {
            Mail::to($to)->send(new PortfolioContact(
                name: $validated['name'],
                email: $validated['email'],
                body: $validated['message'],
            ));
        }

        return back()->with('status', 'Thanks! Your message has been sent.');
    }
}
