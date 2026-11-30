<?php
/**
 * Class Form menyimpan definisi field lalu menghasilkan HTML form.
 * Tipe yang didukung: text, date, password, textarea, select, radio, checkbox.
 */
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = 'proses.php', $submit = 'Kirim Data')
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = 'text', $options = [], $required = false, $default = '')
    {
        $allowed = ['text', 'date', 'password', 'textarea', 'select', 'radio', 'checkbox'];
        if (!in_array($type, $allowed, true)) {
            $type = 'text';
        }

        $this->fields[] = [
            'name' => $name,
            'label' => $label,
            'type' => $type,
            'options' => $options,
            'required' => $required,
            'default' => $default
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        foreach ($this->fields as $field) {
            $name = $this->e($field['name']);
            $required = $field['required'] ? ' required' : '';
            $default = $this->e($field['default']);

            echo '<div class="field"><label>' . $this->e($field['label']) . '</label>';

            switch ($field['type']) {
                case 'textarea':
                    echo '<textarea name="' . $name . '" rows="4"' . $required . '>' . $default . '</textarea>';
                    break;
                case 'select':
                    echo '<select name="' . $name . '"' . $required . '>';
                    foreach ($field['options'] as $value => $label) {
                        $selected = ((string) $value === (string) $field['default']) ? ' selected' : '';
                        echo '<option value="' . $this->e($value) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case 'radio':
                    foreach ($field['options'] as $value => $label) {
                        echo '<label class="choice"><input type="radio" name="' . $name . '" value="' . $this->e($value) . '"' . $required . '> ' . $this->e($label) . '</label>';
                        $required = ''; // required cukup pada salah satu radio dalam grup.
                    }
                    break;
                case 'checkbox':
                    foreach ($field['options'] as $value => $label) {
                        echo '<label class="choice"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($value) . '"> ' . $this->e($label) . '</label>';
                    }
                    break;
                default:
                    echo '<input type="' . $this->e($field['type']) . '" name="' . $name . '" value="' . $default . '"' . $required . '>';
            }
            echo '</div>';
        }
        echo '<button type="submit">' . $this->e($this->submit) . '</button>';
        echo '</form>';
    }
}
