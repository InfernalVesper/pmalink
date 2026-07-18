<?php

namespace Pterodactyl\Http\Controllers\Admin\Extensions\{identifier};

use Illuminate\View\View;
use Illuminate\View\Factory as ViewFactory;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Http\Requests\Admin\AdminFormRequest;
use Illuminate\Http\RedirectResponse;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;

use Pterodactyl\BlueprintFramework\Libraries\ExtensionLibrary\Admin\BlueprintAdminLibrary as BlueprintExtensionLibrary;

class {identifier}ExtensionController extends Controller
{
    public function __construct(
        private ViewFactory $view,
        private BlueprintExtensionLibrary $blueprint,
        private SettingsRepositoryInterface $settings,
    ) {}

    public function index(): View
    {
        $phpmyadminUrl = $this->blueprint->dbGet('{identifier}', 'phpmyadmin_url');

        return $this->view->make(
            'admin.extensions.{identifier}.index',
            [
                'phpmyadminUrl' => $phpmyadminUrl,
                'root' => '/admin/extensions/{identifier}',
                'blueprint' => $this->blueprint,
            ]
        );
    }

    /**
     * @throws \Pterodactyl\Exceptions\Model\DataValidationException
     * @throws \Pterodactyl\Exceptions\Repository\RecordNotFoundException
     */
    public function update({identifier}SettingsFormRequest $request): RedirectResponse
    {
        foreach ($request->normalize() as $key => $value) {
            $this->settings->set('{identifier}::' . $key, $value);
        }

        $this->blueprint->alert('success', 'phpMyAdmin Link settings saved.');

        return redirect()->route('admin.extensions.{identifier}.index');
    }
}

class {identifier}SettingsFormRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            // Base URL only, no trailing slash, e.g. https://phpmyadmin.example.com
            'phpmyadmin_url' => ['required', 'string', 'url'],
        ];
    }

    public function attributes(): array
    {
        return [
            'phpmyadmin_url' => 'phpMyAdmin URL',
        ];
    }
}
