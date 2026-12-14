<?php
/** Class Form sederhana untuk merender field secara konsisten. */
class Form
{
    private $fields = [];
    private $action;
    private $button;

    public function __construct($action = '', $button = 'Simpan')
    {
        $this->action = $action;
        $this->button = $button;
    }

    public function addField($name, $label, $type = 'text', $value = '', $options = [], $required = false)
    {
        $this->fields[] = compact('name', 'label', 'type', 'value', 'options', 'required');
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public function display()
    {
        echo '<form method="post" action="' . $this->e($this->action) . '">';
        echo '<input type="hidden" name="csrf" value="' . $this->e(Auth::token()) . '">';
        foreach ($this->fields as $field) {
            $name = $this->e($field['name']);
            $required = $field['required'] ? ' required' : '';
            echo '<div class="form-group"><label for="' . $name . '">' . $this->e($field['label']) . '</label>';
            if ($field['type'] === 'textarea') {
                echo '<textarea id="' . $name . '" name="' . $name . '"' . $required . '>' . $this->e($field['value']) . '</textarea>';
            } elseif ($field['type'] === 'select') {
                echo '<select id="' . $name . '" name="' . $name . '"' . $required . '>';
                foreach ($field['options'] as $value => $label) {
                    $selected = ((string) $value === (string) $field['value']) ? ' selected' : '';
                    echo '<option value="' . $this->e($value) . '"' . $selected . '>' . $this->e($label) . '</option>';
                }
                echo '</select>';
            } else {
                echo '<input id="' . $name . '" type="' . $this->e($field['type']) . '" name="' . $name . '" value="' . $this->e($field['value']) . '"' . $required . '>';
            }
            echo '</div>';
        }
        echo '<button class="button" type="submit">' . $this->e($this->button) . '</button></form>';
    }
}
