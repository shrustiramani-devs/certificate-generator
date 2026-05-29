<?php
// Test preview with hardcoded data
$type = 'IPA';
$receiver = 'John Doe';
$organization = 'Test Organization';
$prize = 'Gold';
$year = '2025';

// Create mock data
$meta_values = [
    'Year' => $year,
    'Prize' => $prize,
    'Organization' => $organization,
    'Title' => 'Test Project',
    'Lead Design' => $receiver,
    'Category' => 'Professional',
    'Dedication' => 'Test Dedication'
];

class TestMockItem {
    private $meta_data = [];
    public function __construct($meta_values) {
        $this->meta_data = $meta_values;
    }
    public function get_meta($key, $single = true) {
        return isset($this->meta_data[$key]) ? $this->meta_data[$key] : '';
    }
    public function get_product_id() { return 0; }
    public function get_meta_data() {
        $meta = [];
        foreach ($this->meta_data as $key => $value) {
            $meta[] = (object)['key' => $key, 'value' => $value];
        }
        return $meta;
    }
}

$item = new TestMockItem($meta_values);
$item_meta_data = [];
foreach ($meta_values as $key => $value) {
    $item_meta_data[] = ['key' => $key, 'value' => $value];
}
$order = null;
$product_name = '';
$product_id = 0;

// Try to include your template
$template_file = __DIR__ . '/IPA-official-selection.php';
if (!file_exists($template_file)) {
    die('Template not found: ' . $template_file);
}

ob_start();
include $template_file;
$html = ob_get_clean();

echo '<div style="border:2px solid red; padding:10px; margin:10px; background:#f9f9f9;">';
echo '<strong>TEST PREVIEW MODE</strong> - This is a test<br>';
echo 'Template loaded: ' . basename($template_file) . '<br>';
echo 'Receiver: ' . htmlspecialchars($receiver) . '<br>';
echo '</div>';
echo $html;
?>