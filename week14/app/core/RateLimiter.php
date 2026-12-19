<?php
declare(strict_types=1);

final class RateLimiter {
    private string $directory;
    private int $maxAttempts = 5;
    private int $windowSeconds = 900;

    public function __construct(?string $directory = null) {
        $this->directory = $directory ?? __DIR__ . '/../../storage/ratelimit';
        if (!is_dir($this->directory) && !mkdir($this->directory, 0700, true) && !is_dir($this->directory)) {
            throw new RuntimeException('Không thể khởi tạo vùng lưu rate limit.');
        }
    }

    private function fileFor(string $ip): string {
        return rtrim($this->directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . hash('sha256', $ip) . '.json';
    }

    public function status(string $ip): array {
        $path = $this->fileFor($ip);
        $fp = fopen($path, 'c+');
        if (!$fp) return ['blocked'=>false,'remaining'=>0,'attempts'=>0];
        try {
            flock($fp, LOCK_EX);
            $raw = stream_get_contents($fp);
            $data = json_decode($raw ?: '{}', true);
            if (!is_array($data)) $data = [];
            $now = time();
            $attempts = array_values(array_filter($data['attempts'] ?? [], fn($t) => is_numeric($t) && (int)$t > $now-$this->windowSeconds));
            $lockedUntil = (int)($data['locked_until'] ?? 0);
            if ($lockedUntil <= $now && count($attempts) < $this->maxAttempts) $lockedUntil = 0;
            $this->write($fp, ['attempts'=>$attempts,'locked_until'=>$lockedUntil]);
            return ['blocked'=>$lockedUntil>$now,'remaining'=>max(0,$lockedUntil-$now),'attempts'=>count($attempts)];
        } finally { flock($fp, LOCK_UN); fclose($fp); }
    }

    public function failed(string $ip): array {
        $path=$this->fileFor($ip); $fp=fopen($path,'c+');
        if (!$fp) throw new RuntimeException('Không lưu được số lần đăng nhập.');
        try {
            flock($fp,LOCK_EX); $raw=stream_get_contents($fp); $data=json_decode($raw ?: '{}',true);
            if (!is_array($data)) $data=[];
            $now=time();
            $attempts=array_values(array_filter($data['attempts'] ?? [],fn($t)=>is_numeric($t)&&(int)$t>$now-$this->windowSeconds));
            $attempts[]=$now;
            $lockedUntil=(int)($data['locked_until'] ?? 0);
            if (count($attempts)>=$this->maxAttempts) $lockedUntil=$now+$this->windowSeconds;
            $this->write($fp,['attempts'=>$attempts,'locked_until'=>$lockedUntil]);
            return ['blocked'=>$lockedUntil>$now,'remaining'=>max(0,$lockedUntil-$now),'attempts'=>count($attempts)];
        } finally { flock($fp,LOCK_UN); fclose($fp); }
    }

    public function reset(string $ip): void {
        $path=$this->fileFor($ip);
        if (is_file($path)) @unlink($path);
    }

    private function write($fp,array $data): void {
        rewind($fp); ftruncate($fp,0);
        fwrite($fp,json_encode($data,JSON_THROW_ON_ERROR)); fflush($fp);
    }
}
