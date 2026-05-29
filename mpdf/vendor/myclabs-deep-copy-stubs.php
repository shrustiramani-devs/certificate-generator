<?php
/**
 * Minimal stub for myclabs/deep-copy
 * Note: This is a minimal stub. Full functionality requires the real library.
 */

namespace DeepCopy;

class DeepCopy {
    public function copy($object) {
        // Simple shallow copy fallback
        return unserialize(serialize($object));
    }
    
    public function addFilter($filter) {
        return $this;
    }
    
    public function skipUncloneable($skipUncloneable = true) {
        return $this;
    }
    
    public function __invoke($object) {
        return $this->copy($object);
    }
}

