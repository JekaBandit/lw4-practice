<?php
class RateLimiter {
    private $limit;
    private $interval;
    private $requests = [];
    
    public function __construct($limit, $interval) {
        $this->limit = $limit;
        $this->interval = $interval;
    }
    
    public function allow() {
        $currentTime = time();
        
        $this->cleanOldRequests($currentTime);
        
        if (count($this->requests) < $this->limit) {
            $this->requests[] = $currentTime;
            return true;
        }
        
        return false;
    }
    
    private function cleanOldRequests($currentTime) {
        foreach ($this->requests as $key => $timestamp) {
            if ($timestamp < $currentTime - $this->interval) {
                unset($this->requests[$key]);
            }
        }
        $this->requests = array_values($this->requests);
    }
}

$limiter = new RateLimiter(3, 10);

for ($i = 1; $i <= 5; $i++) {
    if ($limiter->allow()) {
        echo "Запрос $i: РАЗРЕШЕН\n";
    } else {
        echo "Запрос $i: ОТКЛОНЕН (лимит превышен)\n";
    }
}