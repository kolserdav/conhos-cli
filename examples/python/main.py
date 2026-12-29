import os
from flask import Flask, request

PORT = int(os.environ["PORT"])

app = Flask(__name__)


@app.route("/")
def hello_world():
    for name, value in request.headers.items():
        print(f"{name}: {value}")
    return "Hello, Python 1!"


if __name__ == "__main__":
    app.run("0.0.0.0", PORT)
