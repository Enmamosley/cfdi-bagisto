<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = Carbon::now();

        // 1. Create "Facturación (SAT)" attribute group in ALL attribute families
        $families = DB::table('attribute_families')->pluck('id');
        $groupIds = [];

        foreach ($families as $familyId) {
            $maxPosition = (int) DB::table('attribute_groups')
                ->where('attribute_family_id', $familyId)
                ->max('position');

            $groupId = DB::table('attribute_groups')->insertGetId([
                'code' => 'facturacion_sat',
                'name' => 'Facturación (SAT)',
                'column' => 1,
                'position' => $maxPosition + 1,
                'is_user_defined' => 0,
                'attribute_family_id' => $familyId,
            ]);

            $groupIds[$familyId] = $groupId;
        }

        // 2. Create SAT attributes
        $attributes = [
            [
                'code' => 'sat_product_key',
                'admin_name' => 'Clave de Producto SAT',
                'type' => 'text',
                'validation' => 'numeric',
                'position' => 29,
                'is_required' => 0,
                'is_unique' => 0,
                'is_filterable' => 0,
                'is_configurable' => 0,
                'is_user_defined' => 1,
                'is_visible_on_front' => 0,
                'value_per_locale' => 0,
                'value_per_channel' => 0,
                'is_comparable' => 0,
                'enable_wysiwyg' => 0,
                'created_at' => $now,
                'updated_at' => $now,
                'translations' => [
                    'en' => 'SAT Product Key',
                    'es' => 'Clave de Producto SAT',
                ],
            ],
            [
                'code' => 'sat_unit_key',
                'admin_name' => 'Clave de Unidad SAT',
                'type' => 'text',
                'validation' => null,
                'position' => 30,
                'is_required' => 0,
                'is_unique' => 0,
                'is_filterable' => 0,
                'is_configurable' => 0,
                'is_user_defined' => 1,
                'is_visible_on_front' => 0,
                'value_per_locale' => 0,
                'value_per_channel' => 0,
                'is_comparable' => 0,
                'enable_wysiwyg' => 0,
                'created_at' => $now,
                'updated_at' => $now,
                'translations' => [
                    'en' => 'SAT Unit Key',
                    'es' => 'Clave de Unidad SAT',
                ],
            ],
        ];

        foreach ($attributes as $attrData) {
            $translations = $attrData['translations'];
            unset($attrData['translations']);

            $attributeId = DB::table('attributes')->insertGetId($attrData);

            // Create translations
            foreach ($translations as $locale => $name) {
                DB::table('attribute_translations')->insert([
                    'locale' => $locale,
                    'name' => $name,
                    'attribute_id' => $attributeId,
                ]);
            }

            // Assign attribute to the facturacion_sat group in every family
            foreach ($groupIds as $familyId => $groupId) {
                DB::table('attribute_group_mappings')->insert([
                    'attribute_id' => $attributeId,
                    'attribute_group_id' => $groupId,
                    'position' => $attrData['position'],
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $attributeIds = DB::table('attributes')
            ->whereIn('code', ['sat_product_key', 'sat_unit_key'])
            ->pluck('id');

        if ($attributeIds->isNotEmpty()) {
            // Remove attribute values
            DB::table('product_attribute_values')
                ->whereIn('attribute_id', $attributeIds)
                ->delete();

            // Remove group mappings
            DB::table('attribute_group_mappings')
                ->whereIn('attribute_id', $attributeIds)
                ->delete();

            // Remove translations
            DB::table('attribute_translations')
                ->whereIn('attribute_id', $attributeIds)
                ->delete();

            // Remove attributes
            DB::table('attributes')
                ->whereIn('id', $attributeIds)
                ->delete();
        }

        // Remove the facturacion_sat groups
        DB::table('attribute_groups')
            ->where('code', 'facturacion_sat')
            ->delete();
    }
};
