<?php

namespace App\Twig;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

/**
 * Exposes `hgabka_utils.recaptcha.site_key` as a `recaptcha_site_key` Twig
 * global for pagepart views that mount a React form island (e.g.
 * a contact form) with no page-level controller hook to inject it
 * through a render context instead. A plain `%hgabka_utils.recaptcha.site_key%`
 * reference in twig.yaml's globals doesn't work here: TwigExtension resolves
 * its config eagerly during its own load(), which runs before
 * HgabkaUtilsExtension has set that parameter — this class reads it lazily
 * at render time instead, via autowired parameter injection.
 */
class RecaptchaGlobalsExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(
        #[Autowire(param: 'hgabka_utils.recaptcha.site_key')]
        private readonly ?string $recaptchaSiteKey,
    ) {
    }

    public function getGlobals(): array
    {
        return [
            'recaptcha_site_key' => $this->recaptchaSiteKey,
        ];
    }
}
