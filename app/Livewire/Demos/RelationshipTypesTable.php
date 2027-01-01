<?php

namespace App\Livewire\Demos;

use Livewire\Component;

/**
 * Demo page for Relationship Types (hasOne, belongsTo, hasMany, belongsToMany, nested)
 * 
 * This showcases how to display different relationship types in table columns.
 */
class RelationshipTypesTable extends Component
{
    public function render()
    {
        return view('livewire.demos.relationship-types')
            ->layout('layouts.feature-demo', [
                'title' => 'Relationship Types',
                'badge' => 'v3',
                'description' => 'Follow a user’s family across three generations. Search or sort by Parent and Grandparent.',
                'code' => "Column::make('Grandparent', 'parent.parent.name')",
                'gradient' => 'from-indigo-500 to-purple-600',
            ]);
    }
}



