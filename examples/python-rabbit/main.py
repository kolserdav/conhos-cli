import os
import json
from flask import Flask, request
import pika

PORT = int(os.environ["PORT"])

app = Flask(__name__)

RABBIT_HOST = os.environ["RABBIT_HOST"]
RABBIT_PORT = int(os.environ["RABBIT_PORT"])
RABBIT_USER = os.environ["RABBIT_USER"]
RABBIT_PASSWORD = os.environ["RABBIT_PASSWORD"]


def publish_message(message: dict, queue: str = "hello"):
    credentials = pika.PlainCredentials(RABBIT_USER, RABBIT_PASSWORD)
    params = pika.ConnectionParameters(
        host=RABBIT_HOST,
        port=RABBIT_PORT,
        credentials=credentials,
        heartbeat=60,
        blocked_connection_timeout=30,
    )
    connection = pika.BlockingConnection(params)
    try:
        channel = connection.channel()
        channel.queue_declare(queue=queue, durable=True)
        channel.basic_publish(
            exchange="",
            routing_key=queue,
            body=json.dumps(message).encode(),
            properties=pika.BasicProperties(
                content_type="application/json",
                delivery_mode=2,  # persistent
            ),
        )
    finally:
        connection.close()


@app.route("/")
def hello_world():
    for name, value in request.headers.items():
        print(f"{name}: {value}")

    try:
        publish_message({"msg": "Hello, Python Rabbit 1!", "path": request.path})
    except pika.exceptions.AMQPConnectionError as e:
        return f"RabbitMQ error: {e}", 500

    return "Hello, Python Rabbit 1!"


if __name__ == "__main__":
    app.run("0.0.0.0", PORT)
