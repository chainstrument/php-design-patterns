<?php

class SmartyPageTemplate extends BasePageTemplate
{
    public function getContentString(): string
    {
        $title = $this->titleTemplate->getTitle();

        return <<<HTML
        <main class="page">
            $title
            <section>{\$content}</section>
        </main>
        HTML;
    }
}
