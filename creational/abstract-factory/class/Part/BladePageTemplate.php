<?php

class BladePageTemplate extends BasePageTemplate
{
    public function getContentString(): string
    {
        $title = $this->titleTemplate->getTitle();

        return <<<HTML
        <div class="container">
            $title
            <article class="content">{{ \$content }}</article>
        </div>
        HTML;
    }
}
