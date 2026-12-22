import { spawnSync } from 'node:child_process';
import { resolve } from 'node:path';

const env = {
    ...process.env,
    RAYON_NUM_THREADS: process.env.RAYON_NUM_THREADS || '1',
    TOKIO_WORKER_THREADS: process.env.TOKIO_WORKER_THREADS || '1',
    UV_THREADPOOL_SIZE: process.env.UV_THREADPOOL_SIZE || '1',
};

const viteBin = resolve(process.cwd(), 'node_modules/vite/bin/vite.js');
const result = spawnSync(process.execPath, [viteBin, 'build'], {
    stdio: 'inherit',
    env,
});

process.exit(result.status ?? 1);
