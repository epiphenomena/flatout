#!/bin/bash

# Test script for flatout framework
# This script tests the development server using curl

echo "Starting tests for flatout framework..."

# Set the server URL (default to localhost:8000)
SERVER_URL=${1-"http://localhost:8000"}

echo "Testing server at: $SERVER_URL"
echo ""

# Test 1: Check if the home page loads
echo "Test 1: Checking if home page loads..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" $SERVER_URL/)
if [ $HTTP_CODE -eq 200 ]; then
    echo "✓ Home page loads successfully (HTTP $HTTP_CODE)"
else
    echo "✗ Home page failed to load (HTTP $HTTP_CODE)"
    exit 1
fi

echo ""

# Test 2: Check if admin page requires authentication
echo "Test 2: Checking if admin page requires authentication..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" $SERVER_URL/admin/)
if [ $HTTP_CODE -eq 401 ]; then
    echo "✓ Admin page requires authentication (HTTP $HTTP_CODE)"
else
    echo "✗ Admin page should require authentication but returned (HTTP $HTTP_CODE)"
    # Still continue testing
fi

echo ""

# Test 3: Check if CSS loads
echo "Test 3: Checking if CSS loads..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" $SERVER_URL/site/css/style.css)
if [ $HTTP_CODE -eq 200 ]; then
    echo "✓ CSS loads successfully (HTTP $HTTP_CODE)"
else
    echo "✗ CSS failed to load (HTTP $HTTP_CODE)"
fi

echo ""

# Test 4: Check if JS loads
echo "Test 4: Checking if JS loads..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" $SERVER_URL/site/js/script.js)
if [ $HTTP_CODE -eq 200 ]; then
    echo "✓ JavaScript loads successfully (HTTP $HTTP_CODE)"
else
    echo "✗ JavaScript failed to load (HTTP $HTTP_CODE)"
fi

echo ""

# Test 5: Check if subpage loads
echo "Test 5: Checking if subpage loads..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" $SERVER_URL/subpage/)
if [ $HTTP_CODE -eq 200 ]; then
    echo "✓ Subpage loads successfully (HTTP $HTTP_CODE)"
else
    echo "✗ Subpage failed to load (HTTP $HTTP_CODE)"
fi

echo ""

# Test 6: Check if data files are not directly accessible
echo "Test 6: Checking if data files are protected..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" $SERVER_URL/data/site.json)
if [ $HTTP_CODE -eq 403 ] || [ $HTTP_CODE -eq 404 ]; then
    echo "✓ Data directory is protected (HTTP $HTTP_CODE)"
else
    echo "✗ Data directory should be protected but returned (HTTP $HTTP_CODE)"
fi

echo ""

echo "All tests completed!"