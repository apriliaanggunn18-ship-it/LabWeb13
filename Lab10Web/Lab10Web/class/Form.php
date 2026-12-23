<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $value = "")
    {
        $allowed = ["text", "email", "password", "date", "textarea", "select", "radio", "checkbox"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "value" => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST" class="form-data">';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $this->e($field["value"]);
            $required = $field["required"] ? " required" : "";

            echo '<div class="form-group"><label>' . $this->e($field["label"]) . '</label>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="5"' . $required . '>' . $value . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $required . '>';
                    echo '<option value="">-- Pilih --</option>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$field["value"] === (string)$v) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>' . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$field["value"] === (string)$v) ? " checked" : "";
                        echo '<label class="choice"><input type="radio" name="' . $name . '" value="' . $this->e($v) . '"' . $checked . $required . '> ' . $this->e($label) . '</label>';
                    }
                    break;
                case "checkbox":
                    $selectedValues = is_array($field["value"]) ? $field["value"] : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, array_map("strval", $selectedValues), true) ? " checked" : "";
                        echo '<label class="choice"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($v) . '"' . $checked . '> ' . $this->e($label) . '</label>';
                    }
                    break;
                default:
                    echo '<input type="' . $this->e($field["type"]) . '" name="' . $name . '" value="' . $value . '"' . $required . '>';
            }
            echo '</div>';
        }
        echo '<button class="btn" type="submit">' . $this->e($this->submit) . '</button>';
        echo '</form>';
    }
}
