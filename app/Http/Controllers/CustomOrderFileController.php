<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\CustomOrderFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomOrderFileController extends Controller
{
    public function show(CustomOrderFile $customOrderFile): StreamedResponse
    {
        $customOrderFile->loadMissing('customOrder');
        abort_if($customOrderFile->customOrder === null, 404);

        Gate::authorize('viewFile', $customOrderFile->customOrder);

        abort_unless(Storage::disk('public')->exists($customOrderFile->file_path), 404);

        return Storage::disk('public')->response(
            $customOrderFile->file_path,
            $customOrderFile->file_name
        );
    }

    public function download(CustomOrderFile $customOrderFile): StreamedResponse
    {
        $customOrderFile->loadMissing('customOrder');
        abort_if($customOrderFile->customOrder === null, 404);

        Gate::authorize('viewFile', $customOrderFile->customOrder);

        abort_unless(Storage::disk('public')->exists($customOrderFile->file_path), 404);

        return Storage::disk('public')->download(
            $customOrderFile->file_path,
            $customOrderFile->file_name
        );
    }
}
