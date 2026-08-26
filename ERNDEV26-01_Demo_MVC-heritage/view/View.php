<?php

namespace View;

use View\ViewArticle;
use View\ViewUser;

class View{
    private ?array $data;
    private ViewFooter $viewFooter;
    private ViewHeader $viewHeader;
    private ?string $buffer;

    public function __construct(){
        $this->viewFooter = new ViewFooter();
        $this->viewHeader = new ViewHeader("","");
        $this->buffer = null;
        $this->data = null;
    }

    protected function setBuffer(?string $buffer): void {
        $this->buffer = $buffer;
    }

    protected function getBuffer(): ?string {
        return $this->buffer;
    }

    public function launchBuffer(): self {
        return $this;
    }

    public function getData(): array {
        return $this->data;
    }

    public function setData(array $data): self {
        $this->data = $data;
        return $this;
    }

    public function display():void{
        echo $this->buffer;
    }

    public function displayAll():void{
        $this->viewHeader->launchBuffer()->display();
        $this->launchBuffer()->display();
        $this->viewFooter->launchBuffer()->display();
    }
}