from flask import Flask, jsonify
from services.helper import format_message
import psycopg2

app = Flask(__name__)

DB_CONFIG = {
    'host': 'db',
    'database': 'app_db',
    'user': 'app_user',
    'password': 'superpassword'
}

@app.route('/')
def home():
    return jsonify(format_message('Python service running'))

@app.route('/tasks')
def tasks():
    connection = psycopg2.connect(**DB_CONFIG)

    cursor = connection.cursor()
    cursor.execute('SELECT id, title, status FROM tasks')

    rows = cursor.fetchall()

    result = []

    for row in rows:
        result.append({
            'id': row[0],
            'title': row[1],
            'status': row[2]
        })

    cursor.close()
    connection.close()

    return jsonify(result)

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=8001)