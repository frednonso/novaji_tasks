<?php
// Task 1: Extract feeds from CBN website and save to JSON
// Task 2: Download PDFs and update JSON with local file paths

error_reporting(E_ALL);
ini_set('display_errors', 1);
set_time_limit(0); 

class CBNCircularsScraper {
    private $url = 'https://www.cbn.gov.ng/Documents/circulars.html';
    private $jsonFile = 'cbn_circulars.json';
    private $pdfDir = 'pdfs';
    
    public function run() {
        echo "Starting CBN Circulars Scraper...\n\n";
        
        
        echo "TASK 1: Extracting feeds from URL...\n";
        $circulars = $this->extractFeeds();
        
        if (empty($circulars)) {
            die("Error: No circulars found!\n");
        }
        
        echo "Found " . count($circulars) . " circulars\n";
        $this->saveToJSON($circulars);
        echo "✓ Saved to {$this->jsonFile}\n\n";
        
        
        echo "TASK 2: Downloading PDFs...\n";
        $this->createPDFDirectory();
        $updatedCirculars = $this->downloadPDFs($circulars);
        $this->saveToJSON($updatedCirculars);
        echo "✓ PDFs downloaded and JSON updated\n\n";
        
        echo "Process completed successfully!\n";
    }
    
    private function extractFeeds() {
        
        $apiUrl = 'https://www.cbn.gov.ng/api/GetAllCirculars?take=100&skip=0&page=1&pageSize=100';
        
        echo "Fetching data from API: $apiUrl\n";
        $jsonResponse = $this->fetchURL($apiUrl);
        
        if (!$jsonResponse) {
            die("Error: Could not fetch data from API\n");
        }
        
        
        $data = json_decode($jsonResponse, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            die("Error: Invalid JSON response - " . json_last_error_msg() . "\n");
        }
        
        if (empty($data)) {
            die("Error: API returned empty data\n");
        }
        
        $circulars = [];
        
        
        foreach ($data as $item) {
            // URL-encode the path to handle spaces and special characters
            $encodedPath = str_replace(' ', '%20', $item['link']);
            $pdfUrl = 'https://www.cbn.gov.ng' . $encodedPath;
            
            $circulars[] = [
                'ref_no' => $item['refNo'] ?? '',
                'title' => $item['title'] ?? '',
                'url' => $pdfUrl,
                'date' => $item['documentDate'] ?? '',
                'filesize' => $item['filesize'] ?? 0,
                'extracted_at' => date('Y-m-d H:i:s')
            ];
        }
        
        return $circulars;
    }
    

    
    private function fetchURL($url) {
        // Parse and properly encode the URL to handle spaces and special characters
        $parsedUrl = parse_url($url);
        if (isset($parsedUrl['path'])) {
            // Encode each path segment while preserving the path structure
            $pathParts = explode('/', $parsedUrl['path']);
            $encodedParts = array_map('rawurlencode', $pathParts);
            $parsedUrl['path'] = implode('/', $encodedParts);
            
            // Reconstruct the URL
            $url = $parsedUrl['scheme'] . '://' . $parsedUrl['host'];
            if (isset($parsedUrl['port'])) {
                $url .= ':' . $parsedUrl['port'];
            }
            $url .= $parsedUrl['path'];
            if (isset($parsedUrl['query'])) {
                $url .= '?' . $parsedUrl['query'];
            }
        }
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode != 200) {
            echo "Warning: HTTP code $httpCode for $url\n";
        }
        
        return $result;
    }
    
    private function saveToJSON($data) {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        file_put_contents($this->jsonFile, $json);
    }
    
    private function createPDFDirectory() {
        if (!is_dir($this->pdfDir)) {
            mkdir($this->pdfDir, 0755, true);
            echo "Created directory: {$this->pdfDir}\n";
        }
    }
    
    private function downloadPDFs($circulars) {
        $updated = [];
        $count = 0;
        $total = count($circulars);
        
        foreach ($circulars as $circular) {
            $count++;
            echo "[$count/$total] Processing: " . substr($circular['title'], 0, 50) . "...\n";
            
            
            if (preg_match('/\.pdf$/i', $circular['url'])) {
                $pdfContent = $this->fetchURL($circular['url']);
                
                if ($pdfContent) {
                    
                    $filename = $this->sanitizeFilename($circular['ref_no'] ?: $circular['title']);
                    $filepath = $this->pdfDir . '/' . $filename;
                    
                    
                    if (file_put_contents($filepath, $pdfContent)) {
                        $circular['local_pdf_path'] = $filepath;
                        $circular['pdf_downloaded'] = true;
                        $circular['pdf_size'] = strlen($pdfContent);
                        echo "  ✓ Downloaded: $filepath\n";
                    } else {
                        echo "  ✗ Failed to save: $filepath\n";
                        $circular['pdf_downloaded'] = false;
                    }
                } else {
                    echo "  ✗ Failed to download PDF\n";
                    $circular['pdf_downloaded'] = false;
                }
            } else {
                echo "  - Not a PDF link\n";
                $circular['pdf_downloaded'] = false;
            }
            
            $updated[] = $circular;
            
            
            usleep(500000); 
        }
        
        return $updated;
    }
    
    private function sanitizeFilename($title) {
        
        $filename = preg_replace('/[^a-zA-Z0-9\-_]/', '_', $title);
        
        $filename = preg_replace('/_+/', '_', $filename);
        
        $filename = trim($filename, '_');
        
        $filename = substr($filename, 0, 100);
        
        $filename .= '.pdf';
        
        return $filename;
    }
}


$scraper = new CBNCircularsScraper();
$scraper->run();

?>