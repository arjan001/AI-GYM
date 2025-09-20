// Example Node.js Baileys WhatsApp Service
// This is a reference implementation for the Baileys integration
// Install dependencies: npm install @whiskeysockets/baileys express cors dotenv

import { default as makeWASocket, DisconnectReason, useMultiFileAuthState } from '@whiskeysockets/baileys';
import { Boom } from '@hapi/boom';
import express from 'express';
import cors from 'cors';
import dotenv from 'dotenv';

dotenv.config();

const app = express();
app.use(express.json());
app.use(cors());

const PORT = process.env.PORT || 3000;
const API_KEY = process.env.API_KEY || 'your-secret-api-key';
const SESSION_NAME = process.env.SESSION_NAME || 'gym-coach';

// Store active sessions
const sessions = new Map();
const qrCodes = new Map();

// Middleware for API key authentication
const authenticateApiKey = (req, res, next) => {
    const authHeader = req.headers.authorization;
    const token = authHeader && authHeader.split(' ')[1];
    
    if (!token || token !== API_KEY) {
        return res.status(401).json({ error: 'Unauthorized' });
    }
    
    next();
};

// Initialize WhatsApp session
async function initializeSession(sessionName) {
    try {
        const { state, saveCreds } = await useMultiFileAuthState(`./auth_info_${sessionName}`);
        
        const sock = makeWASocket({
            auth: state,
            printQRInTerminal: true,
            logger: {
                level: 'info',
                child: () => console,
                trace: console.trace,
                debug: console.debug,
                info: console.info,
                warn: console.warn,
                error: console.error,
                fatal: console.error
            },
        });

        sock.ev.on('connection.update', (update) => {
            const { connection, lastDisconnect, qr } = update;
            
            if (qr) {
                console.log('QR Code generated for session:', sessionName);
                qrCodes.set(sessionName, qr);
            }
            
            if (connection === 'close') {
                const shouldReconnect = (lastDisconnect?.error instanceof Boom)?.output?.statusCode !== DisconnectReason.loggedOut;
                console.log('Connection closed due to ', lastDisconnect?.error, ', reconnecting ', shouldReconnect);
                
                if (shouldReconnect) {
                    initializeSession(sessionName);
                } else {
                    console.log('Session logged out:', sessionName);
                    sessions.delete(sessionName);
                    qrCodes.delete(sessionName);
                }
            } else if (connection === 'open') {
                console.log('WhatsApp connection opened for session:', sessionName);
                sessions.set(sessionName, sock);
                qrCodes.delete(sessionName); // Clear QR code when connected
            }
        });

        sock.ev.on('creds.update', saveCreds);

        return sock;
    } catch (error) {
        console.error('Error initializing session:', error);
        throw error;
    }
}

// API Routes

// Health check
app.get('/api/status', authenticateApiKey, (req, res) => {
    res.json({
        status: 'online',
        service: 'Baileys WhatsApp Service',
        version: '1.0.0',
        sessions: Array.from(sessions.keys())
    });
});

// Get session status
app.get('/api/session/:sessionName/status', authenticateApiKey, (req, res) => {
    const { sessionName } = req.params;
    const sock = sessions.get(sessionName);
    
    if (!sock) {
        return res.status(404).json({ error: 'Session not found' });
    }
    
    res.json({
        session: sessionName,
        status: 'connected',
        user: sock.user || null
    });
});

// Get QR code for session
app.get('/api/session/:sessionName/qr', authenticateApiKey, (req, res) => {
    const { sessionName } = req.params;
    const qrCode = qrCodes.get(sessionName);
    
    if (!qrCode) {
        return res.status(404).json({ error: 'QR code not available' });
    }
    
    res.json({
        session: sessionName,
        qrCode: qrCode
    });
});

// Initialize session
app.post('/api/session/initialize', authenticateApiKey, async (req, res) => {
    try {
        const { session } = req.body;
        const sessionName = session || SESSION_NAME;
        
        if (sessions.has(sessionName)) {
            return res.json({
                success: true,
                message: 'Session already exists',
                session: sessionName
            });
        }
        
        const sock = await initializeSession(sessionName);
        
        res.json({
            success: true,
            message: 'Session initialized',
            session: sessionName
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            error: error.message
        });
    }
});

// Send message
app.post('/api/send-message', authenticateApiKey, async (req, res) => {
    try {
        const { session, phone, message, options } = req.body;
        const sessionName = session || SESSION_NAME;
        const sock = sessions.get(sessionName);
        
        if (!sock) {
            return res.status(404).json({ error: 'Session not found' });
        }
        
        // Format phone number (remove + and add @s.whatsapp.net)
        const formattedPhone = phone.replace(/[^0-9]/g, '') + '@s.whatsapp.net';
        
        const result = await sock.sendMessage(formattedPhone, { text: message });
        
        res.json({
            success: true,
            messageId: result.key.id,
            phone: phone
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            error: error.message
        });
    }
});

// Send media
app.post('/api/send-media', authenticateApiKey, async (req, res) => {
    try {
        const { session, phone, media, caption, type } = req.body;
        const sessionName = session || SESSION_NAME;
        const sock = sessions.get(sessionName);
        
        if (!sock) {
            return res.status(404).json({ error: 'Session not found' });
        }
        
        // Format phone number
        const formattedPhone = phone.replace(/[^0-9]/g, '') + '@s.whatsapp.net';
        
        let messageContent;
        
        if (type === 'image') {
            messageContent = {
                image: { url: media },
                caption: caption || ''
            };
        } else if (type === 'video') {
            messageContent = {
                video: { url: media },
                caption: caption || ''
            };
        } else if (type === 'document') {
            messageContent = {
                document: { url: media },
                mimetype: 'application/pdf',
                fileName: 'document.pdf'
            };
        } else {
            return res.status(400).json({ error: 'Unsupported media type' });
        }
        
        const result = await sock.sendMessage(formattedPhone, messageContent);
        
        res.json({
            success: true,
            messageId: result.key.id,
            phone: phone,
            media: media
        });
    } catch (error) {
        res.status(500).json({
            success: false,
            error: error.message
        });
    }
});

// Start server
app.listen(PORT, () => {
    console.log(`Baileys WhatsApp Service running on port ${PORT}`);
    console.log(`API Key: ${API_KEY}`);
    console.log(`Default Session: ${SESSION_NAME}`);
});

// Initialize default session on startup
initializeSession(SESSION_NAME).catch(console.error);