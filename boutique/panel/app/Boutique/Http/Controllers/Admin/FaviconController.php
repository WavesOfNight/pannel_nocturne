<?php

namespace Pterodactyl\Boutique\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Boutique\Services\Favicon;
use Pterodactyl\Http\Controllers\Controller;

class FaviconController extends Controller
{
    public function __construct(private AlertsMessageBag $alert, private Favicon $favicon)
    {
    }

    public function index(): View
    {
        return view('boutique.admin.favicon', [
            'version' => $this->favicon->version(),
            'sauvegarde' => $this->favicon->aUneSauvegarde(),
            'gd' => $this->favicon->gdDisponible(),
            'ecriture' => is_writable($this->favicon->dossier()),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'image' => ['required', 'file', 'max:5120', 'mimes:png,jpg,jpeg,webp,gif', 'dimensions:min_width=32,min_height=32,max_width=4096,max_height=4096'],
        ], [
            'image.required' => 'Choisis une image.',
            'image.max' => 'L’image ne doit pas dépasser 5 Mo.',
            'image.mimes' => 'Formats acceptés : PNG, JPG, WEBP ou GIF.',
            'image.dimensions' => 'L’image doit faire entre 32 et 4096 pixels de côté.',
        ]);

        try {
            $this->favicon->remplacer($request->file('image'));
        } catch (\Throwable $exception) {
            report($exception);
            $this->alert->danger(e($exception->getMessage()))->flash();

            return redirect()->route('admin.boutique.favicon');
        }

        $this->alert->success('Favicon mise à jour sur tout le site. Si tu vois encore l’ancienne, vide le cache du navigateur (Ctrl + F5).')->flash();

        return redirect()->route('admin.boutique.favicon');
    }

    public function restaurer(): RedirectResponse
    {
        try {
            $this->favicon->restaurer();
            $this->alert->success('Favicon d’origine restaurée.')->flash();
        } catch (\Throwable $exception) {
            $this->alert->danger(e($exception->getMessage()))->flash();
        }

        return redirect()->route('admin.boutique.favicon');
    }
}
