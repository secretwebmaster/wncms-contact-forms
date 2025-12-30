<?php

namespace Secretwebmaster\WncmsContactForms\Services\Managers;

use Wncms\Services\Managers\ModelManager;
use Secretwebmaster\WncmsContactForms\Models\ContactForm;
use Illuminate\Database\Eloquent\Builder;
use Secretwebmaster\WncmsContactForms\Resources\ContactFormResource;

class ContactFormManager extends ModelManager
{
    protected string $cacheKeyPrefix = 'wncms_contact_forms';
    protected array|string $cacheTags = ['contact_forms'];

    /**
     * Return the model class handled by this manager.
     */
    public function getModelClass(): string
    {
        return ContactForm::class;
    }

    /**
     * Build the query for contact forms listing.
     *
     * @param array $options
     * @return Builder
     */
    protected function buildListQuery(array $options): Builder
    {
        $q = $this->query();

        // Apply relations
        $withs = $options['withs'] ?? ['options'];
        $this->applyWiths($q, $withs);

        // Apply where conditions
        $wheres = $options['wheres'] ?? [];
        $this->applyWhereConditions($q, $wheres);

        // Apply filters
        if (!empty($options['ids'])) {
            $this->applyIds($q, 'id', $options['ids']);
        }

        // Keyword search on title or description
        if (!empty($options['keywords'])) {
            $this->applyKeywordFilter($q, $options['keywords'], ['title', 'description']);
        }

        // Ordering
        $order = $options['order'] ?? 'id';
        $sequence = $options['sequence'] ?? 'desc';
        $isRandom = $options['is_random'] ?? false;
        $this->applyOrdering($q, $order, $sequence, $isRandom);

        // Website scope (if multi-website mode)
        $this->applyWebsiteId($q, $options['website_id'] ?? null);

        return $q;
    }

    /**
     * Render a contact form into HTML.
     *
     * Supported options:
     * - id
     * - slug
     * - idOrSlug
     * - hide_title (bool)
     * - captcha (array)
     *
     * @param array $option
     * @return string|null
     */
    public function render(array $option = []): ?string
    {
        $option = array_merge([
            'id' => null,
            'slug' => null,
            'idOrSlug' => null,
            'hide_title' => false,
        ], $option);

        // resolve identifier (priority: id > slug > idOrSlug)
        $identifier = $option['id']
            ?? $option['slug']
            ?? $option['idOrSlug'];

        if (empty($identifier)) {
            return null;
        }

        $cacheKey = $this->getCacheKey(__METHOD__, [
            'identifier' => $identifier,
            'option' => $option,
        ]);

        $cacheTime = $this->getCacheTime();

        $callback = function () use ($identifier, $option) {

            $contactForm = $this->get([
                is_numeric($identifier) ? 'id' : 'slug' => $identifier,
                'withs' => ['options'],
            ]);

            if (!$contactForm) {
                return null;
            }

            return view('wncms-contact-forms::frontend.contact_forms.render', [
                'contactForm' => $contactForm,
                'hideContactFormTitle' => (bool) $option['hide_title'],
                'renderOptions' => $option,
            ])->render();
        };

        return wncms()->cache()->remember(
            $cacheKey,
            $cacheTime,
            $callback,
            $this->getCacheTag()
        );
    }


    /**
     * Get the contact form resource for frontend rendering or API usage.
     *
     * @param int|string|null $idOrSlug
     * @return ContactFormResource|null
     */
    public function resource(int|string|null $idOrSlug = null): ?array
    {
        if (empty($idOrSlug)) {
            return null;
        }

        $contactForm = $this->get([
            is_numeric($idOrSlug) ? 'id' : 'slug' => $idOrSlug,
            'withs' => ['options'],
        ]);

        if (!$contactForm) {
            return null;
        }

        return (new ContactFormResource($contactForm))->data();
    }
}
