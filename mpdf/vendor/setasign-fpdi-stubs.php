<?php
/**
 * Minimal stubs for setasign/fpdi
 * Note: These are minimal stubs to allow mPDF to load.
 * Full FPDI functionality (PDF importing) will not work without the real library.
 */

namespace setasign\Fpdi;

trait FpdiTrait {
    /**
     * Current reader ID for PDF importing
     * @var string|null
     */
    protected $currentReaderId = null;
    
    /**
     * Object map for imported PDFs
     * @var array
     */
    protected $objectMap = [];
    
    /**
     * PDF readers storage
     * @var array
     */
    protected $pdfReaders = [];
    
    /**
     * Readers array (used by mPDF)
     * @var array
     */
    protected $readers = [];
    
    /**
     * Objects to copy array
     * @var array
     */
    protected $objectsToCopy = [];
    
    /**
     * Imported pages storage
     * @var array
     */
    protected $importedPages = [];
    
    /**
     * Write PDF type value
     * This is a stub implementation. For full functionality, install setasign/fpdi package.
     */
    protected function writePdfType($value) {
        // Minimal stub implementation - basic PDF generation should work
        // For advanced PDF operations, install: composer require setasign/fpdi:^2.1
    }
    
    /**
     * Use imported page from another PDF
     * This will throw an exception as it requires the full FPDI library.
     */
    protected function useImportedPage($pageId, $x = 0, $y = 0, $width = null, $height = null, $adjustPageSize = true) {
        throw new \Exception('PDF import functionality requires setasign/fpdi package. Install via: composer require setasign/fpdi:^2.1');
    }
    
    /**
     * Import a page from another PDF
     * This will throw an exception as it requires the full FPDI library.
     */
    protected function importPage($pageNo, $box = 'CropBox', $groupXObject = true) {
        throw new \Exception('PDF import functionality requires setasign/fpdi package. Install via: composer require setasign/fpdi:^2.1');
    }
    
    /**
     * Get PDF reader by ID (stub)
     * @param string $readerId
     * @return mixed
     */
    protected function getPdfReader($readerId) {
        // Stub method - returns null for basic functionality
        // Full implementation requires setasign/fpdi package
        return isset($this->pdfReaders[$readerId]) ? $this->pdfReaders[$readerId] : null;
    }
    
    // Note: The aliased methods (fpdiWritePdfType, fpdiUseImportedPage, fpdiImportPage)
    // are created by mPDF's trait system, so we don't define them here.
}

namespace setasign\Fpdi\PdfParser\CrossReference;

class CrossReferenceException extends \Exception {}

namespace setasign\Fpdi\PdfParser\Filter;

class AsciiHex {}

namespace setasign\Fpdi\PdfParser\Type;

class PdfArray {}
class PdfDictionary {}
class PdfHexString {}
class PdfIndirectObject {}
class PdfIndirectObjectReference {}
class PdfName {}
class PdfNull {}
class PdfNumeric {}
class PdfStream {}
class PdfString {}
class PdfType {}
class PdfTypeException extends \Exception {}

namespace setasign\Fpdi\PdfReader\DataStructure;

class Rectangle {}

namespace setasign\Fpdi\PdfReader;

class PageBoundaries {}

