<?php

namespace View;

use View\ViewArticle;
use View\ViewUser;

class View{
    protected ?array $data;
    private ViewFooter $viewFooter;
    private ViewHeader $viewHeader;
    protected ?string $buffer;

    public function __construct(){
        $this->viewFooter = new ViewFooter();
        $this->viewHeader = new ViewHeader("","");
    }

    public function launchBuffer(): self {
        return $this;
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