<?php

namespace App\Traits;

use App\Models\AcademicOwner;
use Illuminate\Database\Eloquent\Model;

trait HasAcademicOwner
{
    /**
     * Get the academic owner of the model by traversing relationships.
     */
    public function getAcademicOwner(): ?AcademicOwner // Renamed method
    {
        // 1. If the current model IS the AcademicOwner, return itself.
        if ($this instanceof AcademicOwner) {
            return $this;
        }

        // 2. Check for a direct relationship (e.g., on the Academic model)
        // We call the relationship method, not the property, to prevent recursion.
        if (method_exists($this, 'academicOwner')) {
            return $this->academicOwner()->getResults();
        }

        // 3. Traversal for nested relationships (e.g., Lesson -> Course)
        $nextRelation = null;
        if (method_exists($this, 'course')) {
            $nextRelation = 'course';
        } elseif (method_exists($this, 'academicLevel')) {
            $nextRelation = 'academicLevel';
        } elseif (method_exists($this, 'academic')) {
            $nextRelation = 'academic';
        }

        if ($nextRelation) {
            // Check if the relationship is loaded or load it dynamically
            $parentModel = $this->$nextRelation;
            
            // If the parent model exists, recursively call the standard method (getAcademicOwner) on the parent.
            if ($parentModel && method_exists($parentModel, 'getAcademicOwner')) {
                return $parentModel->getAcademicOwner();
            }
        }

        return null;
    }

    /**
     * Check if the model has a specific academic owner.
     */
    public function hasAcademicOwner(AcademicOwner $academicOwner): bool
    {
        // Call the standard method, not the magic property
        $owner = $this->getAcademicOwner(); 

        return $owner && $owner->is($academicOwner);
    }
}