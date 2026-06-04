<?php

namespace App\View\Components;

use App\Library\RequestHelper;
use Illuminate\View\Component;

class AdminInput extends Component
{
    /**
     * Create a new component instance.
     *
     * @return void
     */

    public function __construct(
        public $title,
        public $name,
        public $type = 'text',
        public $value = null,
        public $count = null,
        public $optionTitle = null,
        public $space = '',
        public $optionKey = 'id',
        public $id = null,
        public $grid = true,
        public $required = false,
        public $rules = [],
        public $class = '',
        public $options = [],
        public $src = null,
        public $isStaticField = false,
        ){}

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        $this->rules = @RequestHelper::getRouteName()[$this->name];
        return view('components.admin-input');
    }
}
