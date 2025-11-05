const express = require('express');
const redis = require('redis');

const app = express();
const PORT = 3000;

const subscriber = redis.createClient({
    database: '3',
    host: 'localhost',
    port: 6379
});

subscriber.on('error', (err) => {
    console.error('Redis Subscriber Error:', err);
});

subscriber.connect().then(() => {
    console.log('Redis subscriber connected');
});

app.use((req, res, next) => {
    res.setHeader('Access-Control-Allow-Origin', '*');
    res.setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
    res.setHeader('Access-Control-Allow-Headers', 'Content-Type');
    next();
});

app.get('/events', async (req, res) => {
    res.setHeader('Content-Type', 'text/event-stream');
    res.setHeader('Cache-Control', 'no-cache');
    res.setHeader('Connection', 'keep-alive');
    res.setHeader('X-Accel-Buffering', 'no');

    res.write(`event: connected\ndata: ${JSON.stringify({ status: 'connected' })}\n\n`);

    const channel = req.query.channel;

    const client = subscriber.duplicate();
    await client.connect();

    await client.subscribe(channel, (message) => {
        try {
            let data;
            try {
                data = JSON.parse(message);
            } catch (e) {
                data = { message };
            }

            res.write(`event: message\ndata: ${JSON.stringify(data)}\n\n`);
        } catch (err) {
            console.error('Error sending message:', err);
        }
    });

    console.log(`Client subscribed to channel: ${channel}`);

    const heartbeat = setInterval(() => {
        res.write(`: heartbeat\n\n`);
    }, 30000);

    req.on('close', async () => {
        clearInterval(heartbeat);
        await client.unsubscribe(channel);
        await client.quit();
        console.log(`Client disconnected from channel: ${channel}`);
    });
});

app.get('/health', (req, res) => {
    res.json({ status: 'ok' });
});

app.listen(PORT, () => {
    console.log(`SSE server running`);
});
