#!/bin/bash

# Start CodeIgniter web server
php spark serve --host=0.0.0.0 --port=${PORT:-8080} &

# Start WebSocket server
php spark websocket:start &

# Start Queue worker
php spark queue:work notifications &
 
# Keep the script running
wait
